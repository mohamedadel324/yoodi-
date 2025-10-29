
    <!-- AI Chat Widget -->
    <div id="ai-chat-widget">
        <!-- Floating Particles Background -->
        <div class="particles-container">
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
        </div>
        
        <!-- Chat Toggle Button with Character -->
        <div id="chat-toggle" class="chat-toggle">
            <div class="character-container">
                <!-- Character Face -->
                <div class="character-face">
                    <div class="character-eyes">
                        <div class="eye left-eye">
                            <div class="pupil"></div>
                        </div>
                        <div class="eye right-eye">
                            <div class="pupil"></div>
                        </div>
                    </div>
                    <div class="character-mouth">
                        <div class="mouth-shape"></div>
                    </div>
                </div>
                <!-- Speech Bubble -->
                <div class="speech-bubble">
                    <span class="bubble-text">هيا نتحدث! 🍎✨</span>
                </div>
            </div>
            <div class="chat-close-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M19 6.41L17.59 5L12 10.59L6.41 5L5 6.41L10.59 12L5 17.59L6.41 19L12 13.41L17.59 19L19 17.59L13.41 12L19 6.41Z" fill="currentColor"/>
                </svg>
            </div>
        </div>

        <!-- Chat Window -->
        <div id="chat-window" class="chat-window">
            <div class="chat-header">
                <div class="chat-header-content">
                    <div class="ai-avatar animated-avatar">
                        <!-- Animated Character Avatar -->
                        <div class="avatar-face">
                            <div class="avatar-eyes">
                                <div class="avatar-eye left">
                                    <div class="avatar-pupil"></div>
                                </div>
                                <div class="avatar-eye right">
                                    <div class="avatar-pupil"></div>
                                </div>
                            </div>
                            <div class="avatar-mouth">
                                <div class="avatar-mouth-shape"></div>
                            </div>
                            <div class="avatar-cheeks">
                                <div class="cheek left-cheek"></div>
                                <div class="cheek right-cheek"></div>
                            </div>
                        </div>
                        <!-- Floating Hearts -->
                        <div class="floating-hearts">
                            <div class="heart">💚</div>
                            <div class="heart">🌟</div>
                            <div class="heart">✨</div>
                        </div>
                    </div>
                    <div class="chat-title">
                        <h4>مساعد التغذية</h4>
                        <span class="status">متحمس لمساعدتك! 🥗💪</span>
                    </div>
                </div>
            </div>
            
            <div class="chat-messages" id="chat-messages">
                <div class="message ai-message">
                    <div class="message-avatar character-avatar">
                        <!-- Mini Character Face -->
                        <div class="mini-face">
                            <div class="mini-eyes">
                                <div class="mini-eye">
                                    <div class="mini-pupil"></div>
                                </div>
                                <div class="mini-eye">
                                    <div class="mini-pupil"></div>
                                </div>
                            </div>
                            <div class="mini-mouth happy"></div>
                        </div>
                    </div>
                    <div class="message-content animated-bubble">
                        <div class="message-reactions">
                            <span class="reaction-emoji">🤗</span>
                        </div>
                        <p>مرحباً بك أيها الإنسان الرائع! 🌈 أنا مساعد التغذية، ومتحمس جداً لأكون رفيقك في رحلة التغذية! ✨ 

يمكنني مساعدتك في حساب مؤشر كتلة الجسم، واقتراح وجبات صحية لذيذة، وإنشاء خطط غذائية مخصصة، ومشاركة نصائح تغذية مذهلة! 🥗💪 

ما هي رحلة الصحة المثيرة التي سنبدأها معاً اليوم؟ 🚀</p>
                        <div class="message-sparkles">
                            <span class="sparkle">✨</span>
                            <span class="sparkle">⭐</span>
                            <span class="sparkle">💫</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="chat-input-container">
                <div class="chat-input-wrapper">
                    <input type="text" id="chat-input" placeholder="أخبرني ما يدور في ذهنك حول الصحة والتغذية! 🌱"   />
                    <button id="send-button" class="send-button">
                        <div class="send-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M2.01 21L23 12L2.01 3L2 10L17 12L2 14L2.01 21Z" fill="currentColor"/>
                            </svg>
                        </div>
                        <div class="send-sparkle">✨</div>
                    </button>
                </div>
                <!-- Quick Action Buttons -->
                <div class="quick-actions">
                    <button class="quick-btn" data-message="احسب مؤشر كتلة الجسم 📊">📊 حساب كتلة الجسم</button>
                    <button class="quick-btn" data-message="اقترح وجبات صحية 🥗">🥗 وجبات صحية</button>
                    <button class="quick-btn" data-message="أنشئ خطة غذائية 📋">📋 خطة غذائية</button>
                    <button class="quick-btn" data-message="شارك نصائح التغذية 💡">💡 نصائح التغذية</button>
                    <button class="quick-btn" data-message="حفزني! 💪">💪 حفزني</button>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* AI Chat Widget Styles */
        #ai-chat-widget {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 9999;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        /* Floating Particles */
        .particles-container {
            position: absolute;
            top: -100px;
            left: -100px;
            right: -100px;
            bottom: -100px;
            pointer-events: none;
            overflow: hidden;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 50%;
            animation: float 6s infinite ease-in-out;
            opacity: 0.6;
        }

        .particle:nth-child(1) { top: 20%; left: 20%; animation-delay: 0s; }
        .particle:nth-child(2) { top: 60%; left: 80%; animation-delay: 1s; }
        .particle:nth-child(3) { top: 80%; left: 40%; animation-delay: 2s; }
        .particle:nth-child(4) { top: 40%; left: 60%; animation-delay: 3s; }
        .particle:nth-child(5) { top: 10%; left: 90%; animation-delay: 4s; }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            33% { transform: translateY(-20px) rotate(120deg); }
            66% { transform: translateY(10px) rotate(240deg); }
        }

        /* Chat Toggle Button with Character */
        .chat-toggle {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #54b948 0%, #7ac943 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 8px 25px rgba(84, 185, 72, 0.3);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: visible;
            font-family: 'Tajawal', 'taleeq-r', sans-serif;
            font-weight: 400;
            line-height: 1.8;
            letter-spacing: 1px;
        }

        .chat-toggle:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 15px 35px rgba(84, 185, 72, 0.4);
        }

        /* Character Container */
        .character-container {
            position: relative;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Character Face */
        .character-face {
            width: 45px;
            height: 45px;
            position: relative;
            animation: breathe 3s infinite ease-in-out;
        }

        @keyframes breathe {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        /* Character Eyes */
        .character-eyes {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            padding: 0 8px;
        }

        .eye {
            width: 8px;
            height: 8px;
            background: white;
            border-radius: 50%;
            position: relative;
            animation: blink 4s infinite;
        }

        .pupil {
            width: 4px;
            height: 4px;
            background: #333;
            border-radius: 50%;
            position: absolute;
            top: 2px;
            left: 2px;
            animation: lookAround 6s infinite ease-in-out;
        }

        @keyframes blink {
            0%, 90%, 100% { transform: scaleY(1); }
            95% { transform: scaleY(0.1); }
        }

        @keyframes lookAround {
            0%, 100% { transform: translate(0, 0); }
            25% { transform: translate(1px, -1px); }
            50% { transform: translate(-1px, 0); }
            75% { transform: translate(0, 1px); }
        }

        /* Character Mouth */
        .character-mouth {
            text-align: center;
            margin-top: 5px;
        }

        .mouth-shape {
            width: 12px;
            height: 6px;
            background: white;
            border-radius: 0 0 12px 12px;
            margin: 0 auto;
            animation: talk 2s infinite ease-in-out;
        }

        @keyframes talk {
            0%, 100% { transform: scaleY(1); }
            50% { transform: scaleY(0.5); }
        }

        /* Speech Bubble */
        .speech-bubble {
            position: absolute;
            top: -45px;
            left: 50%;
            transform: translateX(-50%);
            background: white;
            padding: 8px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
            color: #667eea;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            animation: bounce 2s infinite ease-in-out;
            opacity: 0;
            pointer-events: none;
        }

        .speech-bubble::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 0;
            border-left: 6px solid transparent;
            border-right: 6px solid transparent;
            border-top: 6px solid white;
        }

        .chat-toggle:hover .speech-bubble {
            opacity: 1;
            animation: bounce 2s infinite ease-in-out;
        }

        @keyframes bounce {
            0%, 100% { transform: translateX(-50%) translateY(0); }
            50% { transform: translateX(-50%) translateY(-5px); }
        }

        /* Close Icon */
        .chat-close-icon {
            color: white;
            transition: all 0.3s ease;
            position: absolute;
            opacity: 0;
            transform: rotate(90deg) scale(0.8);
        }

        .chat-toggle.active .character-container {
            opacity: 0;
            transform: rotate(-90deg) scale(0.8);
        }

        .chat-toggle.active .chat-close-icon {
            opacity: 1;
            transform: rotate(0deg) scale(1);
        }

        /* Pulse Animation */
        .chat-toggle::after {
            content: '';
            position: absolute;
            top: -8px;
            left: -8px;
            right: -8px;
            bottom: -8px;
            border: 3px solid rgba(102, 126, 234, 0.4);
            border-radius: 50%;
            animation: pulse 3s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
                opacity: 1;
            }
            100% {
                transform: scale(1.3);
                opacity: 0;
            }
        }

        /* Chat Window */
        .chat-window {
            position: absolute;
            bottom: 90px;
            right: 0;
            width: 400px;
            height: 550px;
            background: white;
            border-radius: 25px;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.15);
            display: flex;
            flex-direction: column;
            opacity: 0;
            visibility: hidden;
            transform: translateY(30px) scale(0.9);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            border: 2px solid rgba(84, 185, 72, 0.1);
            font-family: 'Tajawal', 'taleeq-r', sans-serif;
            direction: rtl;
            font-weight: 400;
            line-height: 1.8;
            letter-spacing: 1px;
        }

        .chat-window.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
        }

        /* Chat Header */
        .chat-header {
            background: linear-gradient(135deg, #54b948 0%, #7ac943 100%);
            padding: 25px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .chat-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: shimmer 4s infinite linear;
        }

        @keyframes shimmer {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .chat-header-content {
            display: flex;
            align-items: center;
            gap: 15px;
            position: relative;
            z-index: 2;
        }

        /* Animated Avatar */
        .animated-avatar {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(10px);
            position: relative;
            animation: avatarPulse 3s infinite ease-in-out;
        }

        @keyframes avatarPulse {
            0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255,255,255,0.4); }
            50% { transform: scale(1.05); box-shadow: 0 0 0 10px rgba(255,255,255,0); }
        }

        /* Avatar Face */
        .avatar-face {
            width: 35px;
            height: 35px;
            position: relative;
        }

        .avatar-eyes {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
            padding: 0 6px;
        }

        .avatar-eye {
            width: 6px;
            height: 6px;
            background: white;
            border-radius: 50%;
            position: relative;
            animation: avatarBlink 5s infinite;
        }

        .avatar-pupil {
            width: 3px;
            height: 3px;
            background: #333;
            border-radius: 50%;
            position: absolute;
            top: 1.5px;
            left: 1.5px;
            animation: avatarLook 8s infinite ease-in-out;
        }

        @keyframes avatarBlink {
            0%, 92%, 100% { transform: scaleY(1); }
            96% { transform: scaleY(0.1); }
        }

        @keyframes avatarLook {
            0%, 100% { transform: translate(0, 0); }
            20% { transform: translate(1px, -0.5px); }
            40% { transform: translate(-1px, 0); }
            60% { transform: translate(0, 1px); }
            80% { transform: translate(0.5px, -1px); }
        }

        .avatar-mouth {
            text-align: center;
            margin-top: 3px;
        }

        .avatar-mouth-shape {
            width: 8px;
            height: 4px;
            background: white;
            border-radius: 0 0 8px 8px;
            margin: 0 auto;
            animation: avatarTalk 3s infinite ease-in-out;
        }

        @keyframes avatarTalk {
            0%, 100% { transform: scaleY(1); }
            50% { transform: scaleY(0.3); }
        }

        /* Avatar Cheeks */
        .avatar-cheeks {
            position: absolute;
            top: 12px;
            width: 100%;
        }

        .cheek {
            width: 4px;
            height: 4px;
            background: rgba(255, 182, 193, 0.6);
            border-radius: 50%;
            position: absolute;
            animation: blush 4s infinite ease-in-out;
        }

        .left-cheek { left: 2px; }
        .right-cheek { right: 2px; }

        @keyframes blush {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 0.8; transform: scale(1.2); }
        }

        /* Floating Hearts */
        .floating-hearts {
            position: absolute;
            top: -10px;
            right: -10px;
            pointer-events: none;
        }

        .heart {
            position: absolute;
            font-size: 12px;
            animation: floatHeart 3s infinite ease-in-out;
            opacity: 0;
        }

        .heart:nth-child(1) { animation-delay: 0s; }
        .heart:nth-child(2) { animation-delay: 1s; }
        .heart:nth-child(3) { animation-delay: 2s; }

        @keyframes floatHeart {
            0% { opacity: 0; transform: translateY(0) scale(0.5); }
            20% { opacity: 1; transform: translateY(-10px) scale(1); }
            80% { opacity: 1; transform: translateY(-20px) scale(1); }
            100% { opacity: 0; transform: translateY(-30px) scale(0.5); }
        }

        .chat-title h4 {
            margin: 0;
            font-size: 18px;
            font-family: 'Tajawal', 'taleeq-b', sans-serif;
            font-weight: bold;
            line-height: 1.8;
            letter-spacing: 1px;
            font-weight: 700;
            text-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }

        .status {
            font-size: 13px;
            opacity: 0.9;
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 2px;
        }

        .status::before {
            content: '';
            width: 8px;
            height: 8px;
            background: #54b948;
            border-radius: 50%;
            animation: statusBlink 2s infinite;
            box-shadow: 0 0 6px #54b948;
        }

        @keyframes statusBlink {
            0%, 50% { opacity: 1; transform: scale(1); }
            51%, 100% { opacity: 0.4; transform: scale(0.8); }
        }

        /* Chat Messages */
        .chat-messages {
            flex: 1;
            padding: 25px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
            background: linear-gradient(180deg, #fafbff 0%, #f8fafc 100%);
        }

        .chat-messages::-webkit-scrollbar {
            width: 6px;
        }

        .chat-messages::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 3px;
        }

        .chat-messages::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #54b948, #7ac943);
            border-radius: 3px;
        }

        .message {
            display: flex;
            gap: 12px;
            animation: messageSlideIn 0.5s ease-out;
        }

        @keyframes messageSlideIn {
            from {
                opacity: 0;
                transform: translateY(20px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* Character Avatar in Messages */
        .character-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: linear-gradient(135deg, #54b948 0%, #7ac943 100%);
            position: relative;
            animation: avatarBob 2s infinite ease-in-out;
        }

        @keyframes avatarBob {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-2px); }
        }

        /* Mini Face */
        .mini-face {
            width: 24px;
            height: 24px;
            position: relative;
        }

        .mini-eyes {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
            padding: 0 4px;
        }

        .mini-eye {
            width: 4px;
            height: 4px;
            background: white;
            border-radius: 50%;
            position: relative;
            animation: miniBlink 6s infinite;
        }

        .mini-pupil {
            width: 2px;
            height: 2px;
            background: #333;
            border-radius: 50%;
            position: absolute;
            top: 1px;
            left: 1px;
        }

        @keyframes miniBlink {
            0%, 94%, 100% { transform: scaleY(1); }
            97% { transform: scaleY(0.1); }
        }

        .mini-mouth {
            width: 6px;
            height: 3px;
            margin: 0 auto;
            border-radius: 0 0 6px 6px;
            background: white;
        }

        .mini-mouth.happy {
            animation: miniSmile 3s infinite ease-in-out;
        }

        @keyframes miniSmile {
            0%, 100% { transform: scaleX(1); }
            50% { transform: scaleX(1.3); }
        }

        .user-message {
            flex-direction: row-reverse;
        }

        .user-message .message-avatar {
            background: #f1f5f9;
            color: #64748b;
        }

        /* Animated Message Bubbles */
        .animated-bubble {
            background: white;
            padding: 16px 20px;
            border-radius: 20px 20px 20px 5px;
            max-width: 300px;
            position: relative;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            border: 1px solid rgba(84, 185, 72, 0.1);
            animation: bubbleGlow 3s infinite ease-in-out;
        }

        @keyframes bubbleGlow {
            0%, 100% { box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
            50% { box-shadow: 0 6px 25px rgba(84, 185, 72, 0.15); }
        }

        .user-message .message-content {
            background: linear-gradient(135deg, #54b948 0%, #7ac943 100%);
            color: white;
            border-radius: 20px 20px 5px 20px;
            border: none;
        }

        /* Message Reactions */
        .message-reactions {
            position: absolute;
            top: -8px;
            right: 15px;
            background: white;
            border-radius: 15px;
            padding: 4px 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            animation: reactionBounce 2s infinite ease-in-out;
        }

        @keyframes reactionBounce {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .reaction-emoji {
            font-size: 14px;
        }

        /* Message Sparkles */
        .message-sparkles {
            position: absolute;
            bottom: -5px;
            right: 10px;
            display: flex;
            gap: 5px;
        }

        .sparkle {
            font-size: 10px;
            animation: sparkleFloat 2s infinite ease-in-out;
            opacity: 0.7;
        }

        .sparkle:nth-child(1) { animation-delay: 0s; }
        .sparkle:nth-child(2) { animation-delay: 0.5s; }
        .sparkle:nth-child(3) { animation-delay: 1s; }

        @keyframes sparkleFloat {
            0%, 100% { transform: translateY(0) rotate(0deg); opacity: 0.7; }
            50% { transform: translateY(-5px) rotate(180deg); opacity: 1; }
        }

        .message-content p {
            margin: 0;
            font-size: 14px;
            line-height: 2;
            position: relative;
            z-index: 1;
            font-family: 'Tajawal', 'taleeq-r', sans-serif;
            font-weight: 400;
            letter-spacing: 1px;
        }

        /* Chat Input */
        .chat-input-container {
            padding: 20px 25px;
            border-top: 1px solid #e2e8f0;
            background: white;
        }

        .chat-input-wrapper {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-bottom: 15px;
        }

        #chat-input {
            flex: 1;
            padding: 14px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 25px;
            outline: none;
            font-size: 14px;
            transition: all 0.3s ease;
            background: #fafbff;
            font-family: 'Tajawal', 'taleeq-r', sans-serif;
            font-weight: 400;
            line-height: 2;
            letter-spacing: 1px;
            direction: rtl;
            color: #000000 !important;
            -webkit-text-fill-color: #000000 !important;
        }

        #chat-input:focus {
            border-color: #54b948;
            box-shadow: 0 0 0 4px rgba(84, 185, 72, 0.1);
            background: white;
            color: #000000 !important;
            -webkit-text-fill-color: #000000 !important;
        }

        #chat-input::placeholder {
            color: #9ca3af;
            font-family: 'Tajawal', 'taleeq-r', sans-serif;
            font-weight: 400;
            opacity: 0.8;
        }

        /* Animated Send Button */
        .send-button {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 50%;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .send-button:hover {
            transform: scale(1.1) rotate(15deg);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .send-button:active {
            transform: scale(0.95);
        }

        .send-icon {
            transition: all 0.3s ease;
            z-index: 2;
        }

        .send-sparkle {
            position: absolute;
            top: 5px;
            right: 5px;
            font-size: 10px;
            animation: sparkleRotate 2s infinite linear;
            opacity: 0.8;
        }

        @keyframes sparkleRotate {
            0% { transform: rotate(0deg) scale(1); }
            50% { transform: rotate(180deg) scale(1.2); }
            100% { transform: rotate(360deg) scale(1); }
        }

        /* Quick Action Buttons */
        .quick-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .quick-btn {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            border: 1px solid rgba(102, 126, 234, 0.2);
            border-radius: 20px;
            padding: 8px 12px;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #667eea;
            font-weight: 500;
            font-family: 'Tajawal', 'taleeq-r', sans-serif;
            line-height: 2;
            letter-spacing: 1px;
        }

        .quick-btn:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        /* Responsive Design */
        @media (max-width: 480px) {
            .chat-window {
                width: calc(100vw - 40px);
                height: calc(100vh - 160px);
                bottom: 90px;
                right: 20px;
                left: 20px;
            }
            
            .quick-actions {
                justify-content: center;
            }
        }

        /* Enhanced Typing Animation */
        .typing-indicator {
            display: flex;
            gap: 6px;
            padding: 16px 20px;
            background: white;
            border-radius: 20px 20px 20px 5px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .typing-dot {
            width: 8px;
            height: 8px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            animation: typingBounce 1.4s infinite ease-in-out;
        }

        .typing-dot:nth-child(2) {
            animation-delay: 0.2s;
        }

        .typing-dot:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes typingBounce {
            0%, 60%, 100% {
                transform: translateY(0) scale(1);
            }
            30% {
                transform: translateY(-15px) scale(1.2);
            }
        }

        /* Character Emotion Animations */
        @keyframes happyAnimation {
            0%, 100% { transform: scale(1) rotate(0deg); }
            25% { transform: scale(1.1) rotate(-5deg); }
            75% { transform: scale(1.1) rotate(5deg); }
        }

        @keyframes excitedAnimation {
            0%, 100% { transform: scale(1) translateY(0); }
            25% { transform: scale(1.2) translateY(-5px); }
            50% { transform: scale(1.15) translateY(-3px); }
            75% { transform: scale(1.2) translateY(-5px); }
        }

        @keyframes thinkingAnimation {
            0%, 100% { transform: scale(1) rotate(0deg); }
            50% { transform: scale(1.05) rotate(-2deg); }
        }

        @keyframes caringAnimation {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        @keyframes encouragingAnimation {
            0%, 100% { transform: scale(1) rotate(0deg); }
            20% { transform: scale(1.15) rotate(-10deg); }
            40% { transform: scale(1.15) rotate(10deg); }
            60% { transform: scale(1.15) rotate(-10deg); }
            80% { transform: scale(1.15) rotate(10deg); }
        }

        @keyframes idleBlink {
            0%, 90%, 100% { transform: scaleY(1); }
            95% { transform: scaleY(0.1); }
        }

        /* Enhanced Message Reactions */
        .message-reaction {
            position: absolute;
            top: -8px;
            right: 15px;
            background: white;
            border-radius: 15px;
            padding: 4px 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            animation: reactionFloat 3s infinite ease-in-out;
            font-size: 14px;
        }

        @keyframes reactionFloat {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-3px) scale(1.1); }
        }

        /* Enhanced Sparkles */
        .sparkles {
            position: absolute;
            bottom: -5px;
            right: 10px;
            font-size: 10px;
            animation: sparkleGlow 2s infinite ease-in-out;
            opacity: 0.8;
        }

        @keyframes sparkleGlow {
            0%, 100% { 
                transform: translateY(0) rotate(0deg) scale(1); 
                opacity: 0.8; 
            }
            50% { 
                transform: translateY(-3px) rotate(180deg) scale(1.2); 
                opacity: 1; 
            }
        }

        /* Thinking Bubble */
        .thinking-bubble {
            position: absolute;
            top: -10px;
            right: 10px;
            font-size: 16px;
            animation: thinkingFloat 2s infinite ease-in-out;
        }

        @keyframes thinkingFloat {
            0%, 100% { transform: translateY(0) rotate(-5deg); }
            50% { transform: translateY(-5px) rotate(5deg); }
        }

        /* Enhanced Mini Face Emotions */
        .mini-mouth.thinking {
            width: 4px;
            height: 2px;
            border-radius: 2px;
            animation: thinkingMouth 2s infinite ease-in-out;
        }

        @keyframes thinkingMouth {
            0%, 100% { transform: scaleX(1); }
            50% { transform: scaleX(0.7); }
        }

        .mini-mouth.excited {
            width: 8px;
            height: 4px;
            animation: excitedMouth 1s infinite ease-in-out;
        }

        @keyframes excitedMouth {
            0%, 100% { transform: scaleX(1) scaleY(1); }
            50% { transform: scaleX(1.3) scaleY(1.2); }
        }

        .mini-mouth.caring {
            width: 6px;
            height: 3px;
            animation: caringMouth 3s infinite ease-in-out;
        }

        @keyframes caringMouth {
            0%, 100% { transform: scaleX(1); }
            50% { transform: scaleX(1.1); }
        }

        .mini-mouth.encouraging {
            width: 7px;
            height: 4px;
            animation: encouragingMouth 0.8s infinite ease-in-out;
        }

        @keyframes encouragingMouth {
            0%, 100% { transform: scaleX(1) scaleY(1); }
            50% { transform: scaleX(1.4) scaleY(1.3); }
        }

        /* Sparkle Animation for Send Button */
        @keyframes sparkle {
            0% { transform: scale(1) rotate(0deg); }
            25% { transform: scale(1.1) rotate(90deg); }
            50% { transform: scale(1.2) rotate(180deg); }
            75% { transform: scale(1.1) rotate(270deg); }
            100% { transform: scale(1) rotate(360deg); }
        }

        /* Message Entrance Animation */
        .message {
            opacity: 1;
            transform: translateY(0);
            transition: all 0.3s ease;
        }
        
        /* Typing indicator should always be visible */
        #typing-indicator {
            opacity: 1 !important;
            transform: translateY(0) !important;
        }
    </style>

    <script>
        // AI Chat Widget JavaScript
        (function() {
            // Function to initialize chat widget
            function initChatWidget() {
            const chatToggle = document.getElementById('chat-toggle');
            const chatWindow = document.getElementById('chat-window');
            const chatInput = document.getElementById('chat-input');
            const sendButton = document.getElementById('send-button');
            const chatMessages = document.getElementById('chat-messages');
            const quickButtons = document.querySelectorAll('.quick-btn');

            // Character emotions and responses
            const characterEmotions = {
                happy: ['😊', '😄', '🤗', '😁', '🥰'],
                excited: ['🤩', '✨', '🎉', '💫', '🌟'],
                thinking: ['🤔', '💭', '🧠', '💡', '🔍'],
                caring: ['💚', '🌱', '💪', '🥗', '❤️'],
                encouraging: ['👏', '🙌', '💪', '🔥', '⭐']
            };

            // Character responses based on keywords
            const characterResponses = {
                bmi: {
                    emotion: 'thinking',
                    responses: [
                        "دعني أساعدك في حساب مؤشر كتلة الجسم! 📊 أنا متحمس لمساعدتك في تتبع رحلتك الصحية! 🌟",
                        "حساب مؤشر كتلة الجسم قادم! 💪 أحب مساعدتك في المقاييس الصحية! 🤗",
                        "وقت الرياضيات الصحية! 🧮✨ مؤشر كتلة الجسم سيعطينا رؤى رائعة! 😊"
                    ]
                },
                meal: {
                    emotion: 'excited',
                    responses: [
                        "أوه، تخطيط الوجبات! 🍽️✨ هذا أحد مواضيعي المفضلة! دعني أقترح شيئاً لذيذاً وصحياً! 🥗💚",
                        "ياي! وقت الطعام! 🎉 لدي الكثير من أفكار الوجبات الصحية المذهلة لك! 🌟",
                        "أنا متحمس جداً لمساعدتك في الوجبات! 🤩 الأكل الصحي يمكن أن يكون لذيذاً جداً! 🥑🍓"
                    ]
                },
                diet: {
                    emotion: 'caring',
                    responses: [
                        "خطة غذائية مخصصة! 📋💚 أنا هنا لإنشاء شيء مثالي لنمط حياتك! 🌱",
                        "دعنا نبني خطة غذائية مذهلة معاً! 💪✨ رحلتك الصحية مهمة جداً بالنسبة لي! 🤗",
                        "تخطيط النظام الغذائي هو تخصصي! 🥗💫 سأتأكد من أنه صحي وممتع! 😊"
                    ]
                },
                tips: {
                    emotion: 'encouraging',
                    responses: [
                        "نصائح التغذية في طريقها إليك! 💡🌟 لدي الكثير من الرؤى المفيدة لأشاركها! 🤗",
                        "أحب مشاركة حكمة التغذية! 🧠✨ دعني أعطيك بعض النصائح المغيرة للعبة! 💪",
                        "وقت سحر التغذية! ✨💚 هذه النصائح ستعزز رحلتك الصحية! 🚀"
                    ]
                },
                motivate: {
                    emotion: 'encouraging',
                    responses: [
                        "أنت قادر على هذا! 💪🔥 رحلتك الصحية مذهلة وأؤمن بك 100%! 🌟",
                        "أنت رائع بشكل مطلق! 🤩✨ كل خيار صحي تتخذه هو انتصار! 🏆💚",
                        "أنا أكبر مشجعيك! 📣💪 أنت تفعل أشياء مذهلة لصحتك! 🎉❤️"
                    ]
                }
            };

            // Animate character face based on emotion
            function animateCharacterEmotion(emotion) {
                const chatToggleFace = chatToggle.querySelector('.character-face');
                const headerAvatar = document.querySelector('.chat-header .animated-avatar');
                
                if (chatToggleFace) {
                    chatToggleFace.style.animation = 'none';
                    setTimeout(() => {
                        chatToggleFace.style.animation = `${emotion}Animation 1s ease-in-out`;
                    }, 10);
                }
                
                if (headerAvatar) {
                    headerAvatar.style.animation = 'none';
                    setTimeout(() => {
                        headerAvatar.style.animation = `${emotion}Animation 1s ease-in-out`;
                    }, 10);
                }
            }

            // Get random emotion emoji
            function getEmotionEmoji(emotion) {
                const emojis = characterEmotions[emotion] || characterEmotions.happy;
                return emojis[Math.floor(Math.random() * emojis.length)];
            }

            // Get character response based on message content
            function getCharacterResponse(message) {
                const lowerMessage = message.toLowerCase();
                
                if (lowerMessage.includes('bmi') || lowerMessage.includes('calculate')) {
                    return characterResponses.bmi;
                } else if (lowerMessage.includes('meal') || lowerMessage.includes('food') || lowerMessage.includes('eat')) {
                    return characterResponses.meal;
                } else if (lowerMessage.includes('diet') || lowerMessage.includes('plan')) {
                    return characterResponses.diet;
                } else if (lowerMessage.includes('tip') || lowerMessage.includes('advice') || lowerMessage.includes('nutrition')) {
                    return characterResponses.tips;
                } else if (lowerMessage.includes('motivate') || lowerMessage.includes('encourage') || lowerMessage.includes('support')) {
                    return characterResponses.motivate;
                } else {
                    return {
                        emotion: 'happy',
                        responses: [
                            "That's interesting! 🤗 Tell me more about your health and nutrition goals! 💚",
                            "I'm here to help with anything nutrition-related! 😊✨ What would you like to explore? 🌟",
                            "Great question! 💡 I love talking about health and wellness! 🥗💪"
                        ]
                    };
                }
            }

            // Toggle chat window with character reaction
            chatToggle.addEventListener('click', function() {
                chatToggle.classList.toggle('active');
                chatWindow.classList.toggle('active');
                
                // Animate character excitement when opening
                if (chatWindow.classList.contains('active')) {
                    animateCharacterEmotion('excited');
                    setTimeout(() => {
                        chatInput.focus();
                    }, 400);
                } else {
                    animateCharacterEmotion('happy');
                }
            });

            // Send message function with character reactions
            function sendMessage() {
                const message = chatInput.value.trim();
                if (message) {
                    addMessage(message, 'user');
                    chatInput.value = '';
                    
                    // Show typing indicator with character thinking
                    console.log('Showing typing indicator...');
                    showTypingIndicator();
                    animateCharacterEmotion('thinking');
                    
                    // Call Laravel backend API
                    console.log('Sending message to API:', message);
                    fetch('{{ route("chat") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ message: message })
                    })
                    .then(response => {
                        console.log('Response status:', response.status);
                        if (!response.ok) {
                            throw new Error('Network response was not ok: ' + response.status);
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('API Response:', data);
                        hideTypingIndicator();
                        if (data.response) {
                            const emotion = data.emotion || 'happy';
                            animateCharacterEmotion(emotion);
                            addMessage(data.response, 'ai', emotion);
                        } else if (data.error) {
                            animateCharacterEmotion('caring');
                            addMessage(data.error + ' 😔', 'ai', 'caring');
                        } else {
                            animateCharacterEmotion('caring');
                            addMessage('عذراً، لم أتمكن من الحصول على رد. 😔', 'ai', 'caring');
                        }
                    })
                    .catch(error => {
                        console.error('Fetch Error:', error);
                        hideTypingIndicator();
                        animateCharacterEmotion('caring');
                        addMessage('عذراً، حدث خطأ في الاتصال. تأكد من إضافة OPENAI_API_KEY في ملف .env 😔', 'ai', 'caring');
                    });
                }
            }

            // Add message to chat with character emotions
            function addMessage(text, sender, emotion = 'happy') {
                const messageDiv = document.createElement('div');
                messageDiv.className = `message ${sender}-message animated-bubble`;
                
                const avatarDiv = document.createElement('div');
                avatarDiv.className = 'message-avatar';
                
                if (sender === 'ai') {
                    // Create mini character face for AI messages
                    avatarDiv.innerHTML = `
                        <div class="mini-face">
                            <div class="mini-eyes">
                                <div class="mini-eye">
                                    <div class="mini-pupil"></div>
                                </div>
                                <div class="mini-eye">
                                    <div class="mini-pupil"></div>
                                </div>
                            </div>
                            <div class="mini-mouth ${emotion}"></div>
                        </div>
                    `;
                } else {
                    avatarDiv.innerHTML = `
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 12C14.21 12 16 10.21 16 8C16 5.79 14.21 4 12 4C9.79 4 8 5.79 8 8C8 10.21 9.79 12 12 12ZM12 14C9.33 14 4 15.34 4 18V20H20V18C20 15.34 14.67 14 12 14Z" fill="currentColor"/>
                        </svg>
                    `;
                }
                
                const contentDiv = document.createElement('div');
                contentDiv.className = 'message-content';
                
                if (sender === 'ai') {
                    const emoji = getEmotionEmoji(emotion);
                    contentDiv.innerHTML = `
                        <p>${text}</p>
                        <div class="message-reaction">${emoji}</div>
                        <div class="sparkles">✨</div>
                    `;
                } else {
                    contentDiv.innerHTML = `<p>${text}</p>`;
                }
                
                messageDiv.appendChild(avatarDiv);
                messageDiv.appendChild(contentDiv);
                
                chatMessages.appendChild(messageDiv);
                chatMessages.scrollTop = chatMessages.scrollHeight;
                
                // Add entrance animation
                setTimeout(() => {
                    messageDiv.style.opacity = '1';
                    messageDiv.style.transform = 'translateY(0)';
                }, 100);
            }

            // Enhanced typing indicator with character thinking
            function showTypingIndicator() {
                // Remove any existing typing indicator first
                hideTypingIndicator();
                
                const typingDiv = document.createElement('div');
                typingDiv.className = 'message ai-message';
                typingDiv.id = 'typing-indicator';
                // Make it immediately visible
                typingDiv.style.opacity = '1';
                typingDiv.style.transform = 'translateY(0)';
                
                typingDiv.innerHTML = `
                    <div class="message-avatar character-avatar">
                        <div class="mini-face thinking">
                            <div class="mini-eyes">
                                <div class="mini-eye">
                                    <div class="mini-pupil"></div>
                                </div>
                                <div class="mini-eye">
                                    <div class="mini-pupil"></div>
                                </div>
                            </div>
                            <div class="mini-mouth thinking"></div>
                        </div>
                    </div>
                    <div class="message-content">
                        <div class="typing-indicator">
                            <div class="typing-dot"></div>
                            <div class="typing-dot"></div>
                            <div class="typing-dot"></div>
                        </div>
                        <div class="thinking-bubble">💭</div>
                    </div>
                `;
                
                chatMessages.appendChild(typingDiv);
                chatMessages.scrollTop = chatMessages.scrollHeight;
                console.log('Typing indicator added to DOM');
            }

            // Hide typing indicator
            function hideTypingIndicator() {
                const typingIndicator = document.getElementById('typing-indicator');
                if (typingIndicator) {
                    console.log('Removing typing indicator');
                    typingIndicator.remove();
                } else {
                    console.log('No typing indicator found to remove');
                }
            }

            // Quick button functionality with character reactions
            quickButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const message = this.getAttribute('data-message');
                    chatInput.value = message;
                    
                    // Add button press animation
                    this.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        this.style.transform = 'scale(1)';
                        sendMessage();
                    }, 150);
                });
            });

            // Send button click with sparkle effect
            sendButton.addEventListener('click', function() {
                // Add sparkle animation
                this.style.animation = 'sparkle 0.6s ease-in-out';
                setTimeout(() => {
                    this.style.animation = '';
                }, 600);
                sendMessage();
            });

            // Enter key press
            chatInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    sendMessage();
                }
            });

            // Character idle animations
            setInterval(() => {
                if (!chatWindow.classList.contains('active')) {
                    const faces = document.querySelectorAll('.character-face, .animated-avatar');
                    faces.forEach(face => {
                        face.style.animation = 'none';
                        setTimeout(() => {
                            face.style.animation = 'idleBlink 3s ease-in-out';
                        }, 10);
                    });
                }
            }, 8000); // Blink every 8 seconds when idle
            }
            
            // Initialize immediately if DOM is ready, otherwise wait
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initChatWidget);
            } else {
                // DOM is already ready, initialize now
                initChatWidget();
            }
        })();
    </script>
