<script type="text/javascript" src="{{ asset('assets/backoffice/js/vendors.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/backoffice/js/materialize.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/backoffice/js/plugins.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/backoffice/js/search.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/backoffice/js/custom/custom-script.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/backoffice/js/scripts/intro.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/backoffice/js/scripts/ui-alerts.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/backoffice/js/scripts/ui-chips.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/backoffice/js/scripts/ui-navbar.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/backoffice/js/scripts/page-users.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/backoffice/js/scripts/sweetalert2@11.js') }}"></script>
<script async src="https://www.googletagmanager.com/gtag/js?id=G-XT065L7LJ8"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-XT065L7LJ8');
</script>

{{--<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2525109382075091"
     crossorigin="anonymous"></script>
{{--<script type="text/javascript">
    var chatbox = document.getElementById('fb-customer-chat');
    chatbox.setAttribute("page_id", "576802862996299");
    chatbox.setAttribute("attribution", "biz_inbox");
</script>
<script type="text/javascript">
    window.fbAsyncInit = function() {
    FB.init({
        xfbml            : true,
        version          : 'v14.0'
    });
    };

    (function(d, s, id) {
    var js, fjs = d.getElementsByTagName(s)[0];
    if (d.getElementById(id)) return;
    js = d.createElement(s); js.id = id;
    js.src = 'https://connect.facebook.net/es_LA/sdk/xfbml.customerchat.js';
    fjs.parentNode.insertBefore(js, fjs);
    }(document, 'script', 'facebook-jssdk'));
</script>--}}
@include('sweetalert::alert')

<script>
    // Define CKEditor base path globally BEFORE loading the script to prevent 404 errors for contents.css
    window.CKEDITOR_BASEPATH = 'https://cdn.ckeditor.com/4.22.1/standard/';
</script>
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function(event) {
        if(typeof CKEDITOR !== 'undefined') {
            CKEDITOR.config.versionCheck = false;
        }
    });
</script>
<script>
    if (typeof CKEDITOR !== 'undefined') {
        // Disable automatic replacement to prevent conflicts
        CKEDITOR.replaceClass = '';

        // Global configuration
        CKEDITOR.config.versionCheck = false;
        CKEDITOR.config.width = '100%';

        // Initialize when the DOM and CKEditor are fully ready
        $(document).ready(function() {
            $('textarea.ckeditor').each(function() {
                var elId = $(this).attr('id');
                if (elId) {
                    try {
                        if (CKEDITOR.instances[elId]) {
                            CKEDITOR.instances[elId].destroy(true);
                        }
                        CKEDITOR.replace(elId);
                        // Add active class to label to avoid overlap in Materialize CSS
                        $("label[for='" + elId + "']").addClass('active');
                    } catch(e) {
                        console.error("Error initializing CKEditor for " + elId, e);
                    }
                }
            });
        });
    } else {
        console.error("CKEDITOR is not defined. The script may not have loaded.");
    }
</script>

@include('theme.backoffice.layouts.includes.notifications-modal')
@yield('foot')
@include('theme.backoffice.layouts.includes.cmi-datatables-standard')
@include('theme.backoffice.layouts.includes.dynamic-variables-picker')
