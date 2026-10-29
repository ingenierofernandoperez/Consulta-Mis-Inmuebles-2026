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
<script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXX"></script>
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
@yield('foot')
