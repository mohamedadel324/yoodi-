# AI Chat Integration Setup

## Overview
The AI chat widget has been integrated with OpenAI API to provide intelligent responses based on your website's Plan and Meal data.

## Features
- ✅ Responds in Arabic only
- ✅ Uses Plan descriptions and AI_description field
- ✅ Includes Meal information (calories, protein, carbs, fat, fiber)
- ✅ Short and understandable responses
- ✅ Context-aware based on your website content
- ✅ Animated character with emotions

## Setup Instructions

### 1. Add OpenAI API Key to .env file

Open your `.env` file and add the following line:

```bash
OPENAI_API_KEY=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
```

**⚠️ SECURITY WARNING:** Never commit your `.env` file to version control. The API key above should be kept secret.

### 2. Run Database Migration

If you haven't already, run the migration to add the `AI_description` field to the plans table:

```bash
php artisan migrate
```

### 3. Add AI Descriptions to Your Plans

1. Go to your Filament admin panel
2. Navigate to Plans
3. For each plan, fill in the "الوصف للذكاء الاصطناعي" (AI Description) field
4. This field should contain detailed information about the plan that the AI can use to answer questions

### 4. Clear Cache (Optional)

```bash
php artisan config:clear
php artisan cache:clear
```

## How It Works

### Backend (ChatController.php)
- Receives user messages via POST request to `/chat`
- Fetches all Plans with their associated Meals
- Builds a context string with all plan and meal information
- Sends the context + user message to OpenAI API
- Returns AI response with emotion indicator

### Frontend (chat.blade.php)
- User types a message and clicks send
- JavaScript sends AJAX request to Laravel backend
- Shows typing indicator while waiting
- Displays AI response with appropriate character emotion
- Handles errors gracefully

## API Response Format

The chat endpoint returns JSON:

```json
{
  "response": "AI response in Arabic",
  "emotion": "happy|excited|thinking|caring|encouraging"
}
```

## Customization

### Adjust Response Length
In `ChatController.php`, modify the `max_tokens` parameter:

```php
'max_tokens' => 200, // Increase for longer responses
```

### Modify System Prompt
Edit the system message in `ChatController.php` to change AI behavior:

```php
$systemMessage .= "قواعد مهمة:\n";
// Add your custom rules here
```

### Change AI Model
You can use different OpenAI models:

```php
'model' => 'gpt-4', // More capable but more expensive
'model' => 'gpt-3.5-turbo', // Faster and cheaper (current)
```

## Testing

1. Open your website
2. Click on the chat widget button (bottom right)
3. Try asking questions like:
   - "ما هي الباقات المتوفرة؟"
   - "أخبرني عن الوجبات"
   - "كم سعر الباقة؟"
   - "ما هي السعرات الحرارية؟"

## Troubleshooting

### Chat doesn't open
- Check browser console for JavaScript errors
- Ensure CSRF token meta tag is in the head section

### API returns error
- Verify OpenAI API key is correct in `.env`
- Check if you have credits in your OpenAI account
- Review Laravel logs: `storage/logs/laravel.log`

### AI gives wrong information
- Update the AI_description field in your plans
- Add more detailed meal descriptions
- Adjust the system prompt in ChatController

## Files Modified/Created

### Created:
- `app/Http/Controllers/ChatController.php` - Handles AI chat logic
- `AI_CHAT_SETUP.md` - This documentation file

### Modified:
- `resources/views/components/chat.blade.php` - Updated to call backend API
- `resources/views/includes/head.blade.php` - Added CSRF token meta tag
- `routes/web.php` - Added chat route
- `database/migrations/2024_12_04_110706_create_plans_table.php` - Added AI_description field
- `app/Models/Plan.php` - Added AI_description to fillable
- `app/Filament/Resources/PlanResource.php` - Added AI_description form field
- `.env.example` - Added OPENAI_API_KEY

## Cost Considerations

OpenAI API charges per token:
- GPT-3.5-turbo: ~$0.002 per 1K tokens
- Each chat message typically uses 100-300 tokens
- Monitor usage in OpenAI dashboard

## Security Best Practices

1. ✅ Never expose API key in frontend code
2. ✅ Always validate user input
3. ✅ Use CSRF protection (already implemented)
4. ✅ Consider rate limiting for production
5. ✅ Rotate API keys periodically

## Future Enhancements

- Add conversation history/memory
- Implement rate limiting per user
- Add admin panel to view chat logs
- Support for image uploads
- Multi-language support
- Integration with WhatsApp/Telegram
