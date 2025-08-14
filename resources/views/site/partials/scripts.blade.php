<!-- Core JavaScript Files -->
<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery.easing.js') }}"></script>
<script src="{{ asset('assets/js/jquery.nice-select.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/js/plugin.js') }}"></script>
<script src="{{ asset('assets/js/shortcodes.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>

<!-- Configuration Script -->
<script>
    window.REQUIRED_CODE_ERROR_MESSAGE = 'Please choose a country code';
    window.LOCALE = 'en';
    window.EMAIL_INVALID_MESSAGE = window.SMS_INVALID_MESSAGE = "The information provided is invalid. Please review the field format and try again.";
    window.REQUIRED_ERROR_MESSAGE = "This field cannot be left blank. ";
    window.GENERIC_INVALID_MESSAGE = "The information provided is invalid. Please review the field format and try again.";

    window.translation = {
        common: {
            selectedList: '{quantity} list selected',
            selectedLists: '{quantity} lists selected'
        }
    };

    var AUTOHIDE = Boolean(0);
</script>

<!-- Additional Feature Scripts -->
<script src="{{ asset('assets/js/swiper-bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/swiper.js') }}"></script>
<script src="{{ asset('assets/js/jquery-validate.js') }}"></script>
<script src="{{ asset('assets/js/price-ranger.js') }}"></script>

@yield('scripts')

<!-- Crisp Chat Integration -->
@if($crispEnabled && $crispWebsiteId)
<script type="text/javascript">
    window.$crisp=[];
    window.CRISP_WEBSITE_ID="{{ $crispWebsiteId }}";
    (function(){
        const d=document;
        const s=d.createElement("script");
        s.src="https://client.crisp.chat/l.js";
        s.async=1;
        d.getElementsByTagName("head")[0].appendChild(s);
    })();
</script>
@endif

<!-- Car Chat Functionality -->
<script>
    function copyCarNameAndChat(carName) {
        // Copy car name to clipboard
        navigator.clipboard.writeText(carName).then(function() {
            console.log('Car name copied to clipboard: ' + carName);

            // Show a brief notification
            showNotification('Car name copied! Starting chat...', 'success');

            // Start Crisp chat if available
            if (typeof $crisp !== 'undefined' && $crisp.push) {
                // Open Crisp chat
                $crisp.push(["do", "chat:open"]);

                // Set a message with the car name
                setTimeout(function() {
                    $crisp.push(["do", "message:send", ["text", "Hi! I'm interested in the " + carName + ". Can you provide more information?"]]);
                }, 1000);
            } else {
                // Fallback: just show the copied message
                showNotification('Car name copied! Please start a chat manually.', 'info');
            }
        }).catch(function(err) {
            console.error('Failed to copy car name: ', err);
            showNotification('Failed to copy car name', 'error');
        });
    }

    function showNotification(message, type = 'info') {
        // Create a simple notification
        const notification = document.createElement('div');
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 12px 20px;
            border-radius: 4px;
            color: white;
            font-weight: 500;
            z-index: 9999;
            max-width: 300px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transition: all 0.3s ease;
        `;

        // Set background color based on type
        switch(type) {
            case 'success':
                notification.style.backgroundColor = '#4CAF50';
                break;
            case 'error':
                notification.style.backgroundColor = '#f44336';
                break;
            case 'info':
            default:
                notification.style.backgroundColor = '#2196F3';
                break;
        }

        notification.textContent = message;
        document.body.appendChild(notification);

        // Remove notification after 3 seconds
        setTimeout(function() {
            notification.style.opacity = '0';
            notification.style.transform = 'translateX(100%)';
            setTimeout(function() {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 300);
        }, 3000);
    }
</script>
