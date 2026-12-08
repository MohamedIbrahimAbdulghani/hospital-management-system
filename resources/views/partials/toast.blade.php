@if (session()->has('flash_notification'))
    <div class="my-toast-box">
        @foreach (collect(session('flash_notification')) as $message)
            <div class="my-toast my-toast-{{ $message['level'] }}">
                {{ $message['message'] }}
            </div>
        @endforeach
    </div>
    {{ session()->forget('flash_notification') }}

    <style>
        .my-toast-box {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 99999;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .my-toast {
            min-width: 300px;
            padding: 14px 22px;
            border-radius: 10px;
            color: #fff;
            font-size: 15px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
            cursor: pointer;
            animation: toastIn 0.4s ease;
            transition: opacity 0.4s, transform 0.4s;
        }
        .my-toast-success { background: #22c03c; }
        .my-toast-danger  { background: #ee335e; }
        .my-toast-warning { background: #fbbc0b; }
        .my-toast-info    { background: #0162e8; }

        .my-toast.hide {
            opacity: 0;
            transform: translateX(100%);
        }
        @keyframes toastIn {
            from { opacity: 0; transform: translateX(100%); }
            to   { opacity: 1; transform: translateX(0); }
        }
    </style>

    <script>
        document.querySelectorAll('.my-toast').forEach(function (toast) {
            function hideToast() {
                toast.classList.add('hide');
                setTimeout(function () { toast.remove(); }, 400);
            }
            setTimeout(hideToast, 3000);          // تختفي بعد ٣ ثواني
            toast.addEventListener('click', hideToast); // أو لما تدوس عليها
        });
    </script>
@endif
