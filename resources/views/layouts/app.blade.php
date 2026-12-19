<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0'>
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kasespim</title>
    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
    <!-- Icons -->
    <link rel="shortcut icon" href="{{ asset('images/logo.png') }}">
    <!-- Styles -->
    <link rel="stylesheet" id="css-main" href="{{ asset('assets/css/oneui.min.css') }}">
    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>
    <style type="text/css">
    .block-content.scroll {
        max-height: calc(100vh - 180px);
        overflow-y: auto;
    }

    ::placeholder {
        color: grey !important;
        opacity: 0.6 !important;
    }

    img {
        object-fit: contain !important;
    }

    .perpage {
        font-size: .730rem;
        font-weight: 600;
        line-height: 1.75rem;
        text-transform: uppercase;
        letter-spacing: .0625rem;
    }

    span.circle {
        border-radius: 50%;
        border: 1px solid #000000!important;
        -moz-border-radius: 50%;
        -webkit-border-radius: 50%;
        display: inline-block;
        font-weight: bold;
        line-height: 50px;
        margin-right: 5px;
        text-align: center;
        width: 50px;
        color: white;
    }

    @media screen and (max-width: 768px) {
        span.circle {
            line-height: 15px;
            width: 15px;
            font-size: 7px;
        }
    }

    @media screen and (max-width: 992px) {
        span.circle {
            line-height: 15px;
            width: 15px;
            font-size: 8px;
        }
    }

    .blind {
        -webkit-animation: glowing 1500ms infinite;
        -moz-animation: glowing 1500ms infinite;
        -o-animation: glowing 1500ms infinite;
        animation: glowing 1500ms infinite;
    }

    @-webkit-keyframes glowing {
        0% {
            background-color: #30c78d;
            -webkit-box-shadow: 0 0 3px #30c78d;
        }

        50% {
            background-color: #30c78d;
            -webkit-box-shadow: 0 0 40px #30c78d;
        }

        100% {
            background-color: #30c78d;
            -webkit-box-shadow: 0 0 3px #30c78d;
        }
    }

    @-moz-keyframes glowing {
        0% {
            background-color: #30c78d;
            -moz-box-shadow: 0 0 3px #30c78d;
        }

        50% {
            background-color: #30c78d;
            -moz-box-shadow: 0 0 40px #30c78d;
        }

        100% {
            background-color: #30c78d;
            -moz-box-shadow: 0 0 3px #30c78d;
        }
    }

    @-o-keyframes glowing {
        0% {
            background-color: #30c78d;
            box-shadow: 0 0 3px #30c78d;
        }

        50% {
            background-color: #30c78d;
            box-shadow: 0 0 40px #30c78d;
        }

        100% {
            background-color: #30c78d;
            box-shadow: 0 0 3px #30c78d;
        }
    }

    @keyframes glowing {
        0% {
            background-color: #30c78d;
            box-shadow: 0 0 3px #30c78d;
        }

        50% {
            background-color: #30c78d;
            box-shadow: 0 0 40px #30c78d;
        }

        100% {
            background-color: #30c78d;
            box-shadow: 0 0 3px #30c78d;
        }
    }

    </style>
    @yield('style')
    @livewireStyles
</head>

<body>
    <div id="page-container" class="enable-page-overlay side-scroll main-content-narrow side-trans-enabled">
        <!-- Photo By asiatimes.com -->
        <main id="main-container">
            @yield('content')
        </main>
    </div>
    <!-- Template By OneUI -->
    @livewireScripts
    <!-- JS Core -->
    <script src="{{ asset('assets/js/oneui.core.min.js') }}"></script>
    <!-- JS -->
    <script src="{{ asset('assets/js/oneui.app.min.js') }}"></script>
    <!-- Page JS Plugins -->
    <script src="{{ asset('assets/js/plugins/jquery-sparkline/jquery.sparkline.min.js') }}"></script>
    <!-- Page JS Code -->
    <script src="{{ asset('assets/js/pages/be_ui_animations.min.js') }}"></script>
    <!-- Page JS Helpers (jQuery Sparkline Plugins) -->
    <script>
    jQuery(function() {
        One.helpers(['sparkline', 'table-tools-sections']);
    });

    function showPassword() {
        var x = document.getElementById("password");
        var i = document.getElementById("changeicon");

        if (x.type === "password") {
            i.setAttribute("class", "fa fa-eye");
            x.type = "text";
        } else {
            i.setAttribute("class", "fa fa-eye-slash");
            x.type = "password";
        }
    }

    window.livewire.on("Popup", () => {
        $('#create').modal('hide');
        $('#edit').modal('hide');
    });

    </script>
    @yield('javascript')
</body>

</html>
