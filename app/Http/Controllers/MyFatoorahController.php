<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PromoCode;
use App\Models\User;
use App\Models\UserSubscribe;
use Illuminate\Http\Request;
use MyFatoorah\Library\MyFatoorah;
use MyFatoorah\Library\API\Payment\MyFatoorahPayment;
use MyFatoorah\Library\API\Payment\MyFatoorahPaymentStatus;
use Exception;

class MyFatoorahController extends Controller
{
    public function checkout() {

        /* --------------------------- Configurations ------------------------------- */
    //Test
    $mfConfig = [
        /**
         * API Token Key (string)
         * Accepted value:
         * Live Token: https://myfatoorah.readme.io/docs/live-token
         * Test Token: https://myfatoorah.readme.io/docs/test-token
         */
        'apiKey'      => 'rLtt6JWvbUHDDhsZnfpAhpYk4dxYDQkbcPTyGaKp2TYqQgG7FGZ5Th_WD53Oq8Ebz6A53njUoo1w3pjU1D4vs_ZMqFiz_j0urb_BH9Oq9VZoKFoJEDAbRZepGcQanImyYrry7Kt6MnMdgfG5jn4HngWoRdKduNNyP4kzcp3mRv7x00ahkm9LAK7ZRieg7k1PDAnBIOG3EyVSJ5kK4WLMvYr7sCwHbHcu4A5WwelxYK0GMJy37bNAarSJDFQsJ2ZvJjvMDmfWwDVFEVe_5tOomfVNt6bOg9mexbGjMrnHBnKnZR1vQbBtQieDlQepzTZMuQrSuKn-t5XZM7V6fCW7oP-uXGX-sMOajeX65JOf6XVpk29DP6ro8WTAflCDANC193yof8-f5_EYY-3hXhJj7RBXmizDpneEQDSaSz5sFk0sV5qPcARJ9zGG73vuGFyenjPPmtDtXtpx35A-BVcOSBYVIWe9kndG3nclfefjKEuZ3m4jL9Gg1h2JBvmXSMYiZtp9MR5I6pvbvylU_PP5xJFSjVTIz7IQSjcVGO41npnwIxRXNRxFOdIUHn0tjQ-7LwvEcTXyPsHXcMD8WtgBh-wxR8aKX7WPSsT1O8d8reb2aR7K3rkV3K82K_0OgawImEpwSvp9MNKynEAJQS6ZHe_J_l77652xwPNxMRTMASk1ZsJL',
        /*
         * Vendor Country ISO Code (string)
         * Accepted value: KWT, SAU, ARE, QAT, BHR, OMN, JOD, or EGY. Check https://docs.myfatoorah.com/docs/iso-lookups
         */
        'vcCode' => 'SAU',
        /**
         * Test Mode (boolean)
         * Accepted value: true for the test mode or false for the live mode
         */
        'isTest'      => true,
    ];
    
    /* --------------------------- SendPayment Endpoint ------------------------- */
    if(request()->promo_code){
        $promoCode = PromoCode::where('code', request()->promo_code)->where('expiry_date', '>=', now())->where('start_date', '<=', now())->first();
        if($promoCode){
            $invoiceValue   = \App\Models\UserSubscribe::where('user_id', auth()->user()->id)->first()->total_price * (1 - $promoCode->discount_percentage / 100);
        }else{
            return redirect()->back()->withErrors('الكوبون غير موجود');
        }
    }else{
        $invoiceValue       = \App\Models\UserSubscribe::where('user_id', auth()->user()->id)->first()->total_price;
    }
    $displayCurrencyIso = 'SAR';
    
    //Fill customer address array
    /* $customerAddress = array(
      'Block'               => 'Blk #', //optional
      'Street'              => 'Str', //optional
      'HouseBuildingNo'     => 'Bldng #', //optional
      'Address'             => 'Addr', //optional
      'AddressInstructions' => 'More Address Instructions', //optional
      ); */
    
    //Fill invoice item array
    /* $invoiceItems[] = [
      'ItemName'  => 'Item Name', //ISBAN, or SKU
      'Quantity'  => '2', //Item's quantity
      'UnitPrice' => '25', //Price per item
      ]; */
    
    //Fill suppliers array
    /* $suppliers = [
      [
      'SupplierCode'  => 1,
      'InvoiceShare'  => '2',
      'ProposedShare' => null,
      ]
      ]; */
    
    //Parse the phone string
    $phone = auth()->user()->phone;
    
    //------------- Post Fields -------------------------
    //Check https://docs.myfatoorah.com/docs/send-payment#request-model
    $postFields = [
        //Fill required data
        'InvoiceValue'       => $invoiceValue,
        'CustomerName'       => auth()->user()->name,
        'NotificationOption' => 'LNK', //'SMS', 'EML', or 'ALL'
            //Fill optional data
            'DisplayCurrencyIso' => $displayCurrencyIso,
            //'MobileCountryCode'  => $phone[0],
            //'CustomerMobile'     => auth()->user()->phone,
            //'CustomerEmail'      => 'email@example.com',
            'CallBackUrl'        => route('myfatoorah.callback'),
            //'ErrorUrl'           => 'https://example.com/callback.php', //or 'https://example.com/error.php'
            'Language'           => 'ar',
            //'CustomerReference'  => 'orderId',
            //'CustomerCivilId'    => 'CivilId',
            //'UserDefinedField'   => 'This could be string, number, or array',
            //'ExpiryDate'         => '', //The Invoice expires after 3 days by default. Use 'Y-m-d\TH:i:s' format in the 'Asia/Kuwait' time zone.
            //'CustomerAddress'    => $customerAddress,
            //'InvoiceItems'       => $invoiceItems,
            //'Suppliers'          => $suppliers,
    ];
    
    //------------- Call the Endpoint -------------------------
    try {
        $mfObj = new MyFatoorahPayment($mfConfig);
        $data  = $mfObj->sendPayment($postFields);
    
        //You can save payment data in database as per your needs
        $invoiceId   = $data->InvoiceId;
        $paymentLink = $data->InvoiceURL;
    
        //Display the result to your customer
        //Redirect your customer to complete the payment process
        return redirect()->away($paymentLink);
    } catch (Exception $ex) {
        return redirect()->back()->withErrors($ex->getMessage());
    }
    }






    public function callback() {
        $mfConfig = [
            /**
             * API Token Key (string)
             * Accepted value:
             * Live Token: https://myfatoorah.readme.io/docs/live-token
             * Test Token: https://myfatoorah.readme.io/docs/test-token
             */
            'apiKey'      => 'rLtt6JWvbUHDDhsZnfpAhpYk4dxYDQkbcPTyGaKp2TYqQgG7FGZ5Th_WD53Oq8Ebz6A53njUoo1w3pjU1D4vs_ZMqFiz_j0urb_BH9Oq9VZoKFoJEDAbRZepGcQanImyYrry7Kt6MnMdgfG5jn4HngWoRdKduNNyP4kzcp3mRv7x00ahkm9LAK7ZRieg7k1PDAnBIOG3EyVSJ5kK4WLMvYr7sCwHbHcu4A5WwelxYK0GMJy37bNAarSJDFQsJ2ZvJjvMDmfWwDVFEVe_5tOomfVNt6bOg9mexbGjMrnHBnKnZR1vQbBtQieDlQepzTZMuQrSuKn-t5XZM7V6fCW7oP-uXGX-sMOajeX65JOf6XVpk29DP6ro8WTAflCDANC193yof8-f5_EYY-3hXhJj7RBXmizDpneEQDSaSz5sFk0sV5qPcARJ9zGG73vuGFyenjPPmtDtXtpx35A-BVcOSBYVIWe9kndG3nclfefjKEuZ3m4jL9Gg1h2JBvmXSMYiZtp9MR5I6pvbvylU_PP5xJFSjVTIz7IQSjcVGO41npnwIxRXNRxFOdIUHn0tjQ-7LwvEcTXyPsHXcMD8WtgBh-wxR8aKX7WPSsT1O8d8reb2aR7K3rkV3K82K_0OgawImEpwSvp9MNKynEAJQS6ZHe_J_l77652xwPNxMRTMASk1ZsJL',
            /*
             * Vendor Country ISO Code (string)
             * Accepted value: KWT, SAU, ARE, QAT, BHR, OMN, JOD, or EGY. Check https://docs.myfatoorah.com/docs/iso-lookups
             */
            'vcCode' => 'SAU',
            /**
             * Test Mode (boolean)
             * Accepted value: true for the test mode or false for the live mode
             */
            'isTest'      => true,
        ];
        
        /* --------------------------- GetPaymentStatus Endpoint -------------------- */
        
        //Inquiry using InvoiceId
        //InvoiceId should be returned in the send/execute payment endpoit response
        $keyId   = request()->paymentId;
        $KeyType =  'PaymentId';
        
        // //Inquiry using CustomerReference
        // //CustomerReference should be returned in the callback
        // $keyId   = 'test123';
        // $KeyType = 'CustomerReference';
        
        // //Inquiry using PaymentId
        // //PaymentId should be returned in the callback
        // $keyId   = '07073110788180275773';
        // $KeyType = 'PaymentId';
        
        //------------- Call the Endpoint -------------------------
        try {
            $mfObj = new MyFatoorahPaymentStatus($mfConfig);
            $data  = $mfObj->getPaymentStatus($keyId, $KeyType);
            $userSubscribe = UserSubscribe::where('user_id', auth()->user()->id)->first()->plan_id;
            if($data->InvoiceStatus == 'Paid'){
                $payment = new Payment();
                $payment->user_id = auth()->user()->id;
                $payment->invoice_id = $data->InvoiceId;
                $payment->plan_id = $userSubscribe;
                $payment->payment_status = $data->InvoiceStatus;
                $payment->payment_amount = $data->InvoiceDisplayValue;
                $payment->payment_method = $data->InvoiceTransactions[0]->PaymentGateway;
                $payment->payment_date = now();
                $payment->save();
                $user = User::find(auth()->user()->id);
                $user->subscription_start_date = now();
                $user->subscription_end_date = now()->addDays(UserSubscribe::where('user_id', auth()->user()->id)->first()->sub_days);
                $user->save();
            }
            return redirect('/profile')->with('success', 'تم الدفع بنجاح');
        } catch (Exception $ex) {
            dd($ex);
        }
    }
}
