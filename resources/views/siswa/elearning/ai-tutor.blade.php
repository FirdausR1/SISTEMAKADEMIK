@extends('template_backend.home')
@section('heading', 'AI Tutor')
@section('page')
  <li class="breadcrumb-item active">E-Learning</li>
  <li class="breadcrumb-item active">AI Tutor</li>
@endsection
@section('content')
<div class="col-md-12">
    <div class="card card-outline card-warning direct-chat direct-chat-warning shadow-sm">
        <div class="card-header bg-white border-bottom-0">
            <h3 class="card-title font-weight-bold"><i class="fas fa-robot text-warning mr-1"></i> Asisten Belajar Pintar</h3>
            <div class="card-tools">
                <span title="3 New Messages" class="badge badge-warning">Online</span>
            </div>
        </div>
        <div class="card-body">
            <div class="direct-chat-messages" id="chat-box" style="height: 400px; padding: 20px;">
                <!-- Default AI Message -->
                <div class="direct-chat-msg mb-4">
                    <div class="direct-chat-infos clearfix">
                        <span class="direct-chat-name float-left">AI Tutor</span>
                        <span class="direct-chat-timestamp float-right">{{ date('d M Y H:i') }}</span>
                    </div>
                    <img class="direct-chat-img shadow-sm" src="{{ asset('img/favicon.png') }}" alt="message user image">
                    <div class="direct-chat-text bg-light text-dark border-0 shadow-sm py-2 px-3" style="border-radius: 15px;">
                        Halo {{ $siswa->nama_siswa }}! Saya adalah asisten belajarmu. Ada materi yang kurang jelas atau butuh latihan soal? Tanyakan saja di sini!
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer bg-white border-top-0 pb-3">
            <form id="chat-form" action="#" method="post">
                <div class="input-group">
                    <input type="text" id="message-input" name="message" placeholder="Ketik pertanyaanmu di sini..." class="form-control rounded-pill bg-light border-0 px-4" autocomplete="off" required>
                    <span class="input-group-append ml-2">
                        <button type="submit" class="btn btn-warning btn-flat rounded-circle shadow-sm" style="width: 40px; height: 40px; padding: 0;">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </span>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('script')
    <script>
        $("#ElearningMenu").addClass("active");
        $("#liElearning").addClass("menu-open");

        const chatBox = document.getElementById('chat-box');
        
        function appendMessage(sender, name, time, text, isAi = false) {
            let floatDirection = isAi ? 'float-left' : 'float-right';
            let floatDirectionTime = isAi ? 'float-right' : 'float-left';
            let msgClass = isAi ? 'direct-chat-msg' : 'direct-chat-msg right';
            let bgClass = isAi ? 'bg-light text-dark border-0' : 'bg-warning text-dark border-0';
            let imgSrc = isAi ? '{{ asset("img/favicon.png") }}' : 'https://ui-avatars.com/api/?name={{ urlencode($siswa->nama_siswa) }}&background=random'; 
            
            let html = `
                <div class="${msgClass} mb-4">
                    <div class="direct-chat-infos clearfix">
                        <span class="direct-chat-name ${floatDirection}">${name}</span>
                        <span class="direct-chat-timestamp ${floatDirectionTime}">${time}</span>
                    </div>
                    <img class="direct-chat-img shadow-sm" src="${imgSrc}" alt="message user image">
                    <div class="direct-chat-text ${bgClass} shadow-sm py-2 px-3" style="border-radius: 15px;">
                        ${text.replace(/\n/g, '<br>')}
                    </div>
                </div>
            `;
            $('#chat-box').append(html);
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        $('#chat-form').submit(function(e) {
            e.preventDefault();
            let input = $('#message-input');
            let message = input.val().trim();
            
            if(message === '') return;

            let currentTime = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            
            // Append User Message
            appendMessage('user', '{{ $siswa->nama_siswa }}', currentTime, message, false);
            input.val('');

            // Append Typing Indicator
            $('#chat-box').append('<div id="typing-indicator" class="text-muted small ml-5 mb-3"><i>AI Tutor sedang mengetik...</i></div>');
            chatBox.scrollTop = chatBox.scrollHeight;

            $.ajax({
                url: '{{ route("ai.tutor.chat") }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    message: message
                },
                success: function(response) {
                    $('#typing-indicator').remove();
                    let responseTime = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
                    if(response.success) {
                        appendMessage('ai', 'AI Tutor', responseTime, response.reply, true);
                    } else {
                        appendMessage('ai', 'AI Tutor', responseTime, response.reply, true);
                    }
                },
                error: function() {
                    $('#typing-indicator').remove();
                    let responseTime = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
                    appendMessage('ai', 'AI Tutor', responseTime, 'Koneksi gagal. Silakan periksa jaringan internetmu.', true);
                }
            });
        });
    </script>
@endsection
