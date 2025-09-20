@extends('layouts.app')

@section('title', 'Tư vấn trực tuyến')

@section('content')
<div class="container-fluid">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center">
            <img src="{{ $partner->avatar ?? 'https://i.pravatar.cc/64' }}" class="rounded-circle me-3" width="40" height="40" alt="avatar">
            <div>
              <div class="fw-bold">Chat với ADMIN</div>
              <small class="text-muted">Trực tuyến</small>
            </div>
          </div>
        </div>
        <div id="chatBody" class="card-body" style="height: 60vh; overflow-y: auto; background: #f8fafc;">
          @foreach($messages as $m)
            <div class="d-flex mb-3 {{ $m->sender_id === auth()->id() ? 'justify-content-end' : 'justify-content-start' }}">
              <div class="p-2 px-3 rounded-3 {{ $m->sender_id === auth()->id() ? 'bg-success text-white' : 'bg-white' }} shadow-sm" style="max-width: 70%">
                <div class="small">{{ $m->content }}</div>
                <div class="text-end"><small class="text-muted">{{ $m->created_at->setTimezone('Asia/Ho_Chi_Minh')->format('H:i d/m/Y') }}</small></div>
              </div>
            </div>
          @endforeach
        </div>
        <div class="card-footer bg-white">
          <form id="chatForm" class="d-flex gap-2">
            <input type="hidden" name="receiver_id" value="{{ $partner->id }}">
            <input type="text" name="content" class="form-control" placeholder="Nhập tin nhắn..." autocomplete="off">
            <button class="btn btn-success"><i class="fas fa-paper-plane"></i></button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script src="https://js.pusher.com/8.2/pusher.min.js"></script>
<script>
  // Khởi tạo Pusher
  Pusher.logToConsole = true; // bật log để debug
  const pusher = new Pusher('{{ config('broadcasting.connections.pusher.key') }}', {
    cluster: '{{ config('broadcasting.connections.pusher.options.cluster') }}',
    forceTLS: true,
    enabledTransports: ['ws','wss','xhr_streaming','xhr_polling'],
    disableStats: true,
    channelAuthorization: {
      endpoint: '{{ url('/broadcasting/auth') }}',
      transport: 'ajax',
      headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'X-Requested-With': 'XMLHttpRequest' },
      withCredentials: true
    }
  });
  console.log('[CustomerChat] Init subscribe to', 'private-user.{{ auth()->id() }}');
  // Subscribe kênh riêng của current user
  const channel = pusher.subscribe('private-user.{{ auth()->id() }}');
  channel.bind('pusher:subscription_succeeded', function(){
    console.log('[CustomerChat] Subscribed successfully');
  });
  channel.bind('pusher:subscription_error', function(status){
    console.error('[CustomerChat] Subscription error:', status);
  });
  channel.bind('message.sent', function(event) {
    console.log('[CustomerChat] Event message.sent:', event);
    appendMessage(event.message);
  });

  function appendMessage(message) {
    const isMine = Number(message.sender_id) === {{ auth()->id() }};
    const wrapper = document.createElement('div');
    wrapper.className = 'd-flex mb-3 ' + (isMine ? 'justify-content-end' : 'justify-content-start');
    wrapper.innerHTML = `
      <div class="p-2 px-3 rounded-3 ${isMine ? 'bg-success text-white' : 'bg-white'} shadow-sm" style="max-width:70%">
        <div class="small">${message.content.replace(/</g,'&lt;')}</div>
        <div class="text-end"><small class="text-muted">${new Date().toLocaleString('vi-VN', {timeZone: 'Asia/Ho_Chi_Minh', hour: '2-digit', minute: '2-digit', day: '2-digit', month: '2-digit', year: 'numeric'})}</small></div>
      </div>
    `;
    const body = document.getElementById('chatBody');
    body.appendChild(wrapper);
    body.scrollTop = body.scrollHeight;
  }

  // Gửi tin nhắn
  document.getElementById('chatForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const form = e.currentTarget;
    const fd = new FormData(form);
    console.log('[CustomerChat] Sending to receiver_id=', fd.get('receiver_id'));
    const res = await fetch('{{ route('chat.send') }}', {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'X-Requested-With': 'XMLHttpRequest' },
      body: fd
    });
    console.log('[CustomerChat] Send response status:', res.status);
    const data = await res.json();
    console.log('[CustomerChat] Send response json:', data);
    if (data.success) {
      appendMessage(data.data);
      form.content.value = '';
    }
  });

  // Tự cuộn xuống cuối sau khi load xong ảnh, fonts, v.v.
  window.addEventListener('load', function(){
    const body = document.getElementById('chatBody');
    body.scrollTop = body.scrollHeight;
  });
</script>
@endpush
@endsection


