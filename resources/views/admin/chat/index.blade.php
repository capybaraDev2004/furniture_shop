@extends('layouts.admin')

@section('title', 'Chat với khách hàng')

@section('content')
<div class="row g-3">
  <div class="col-lg-4">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-header bg-white fw-bold">Khách hàng</div>
      <div class="list-group list-group-flush" style="max-height: 70vh; overflow-y:auto">
        @foreach($customers as $c)
          <a href="{{ route('admin.chat') }}?user_id={{ $c->id }}" class="list-group-item list-group-item-action d-flex align-items-center {{ isset($partner) && $partner && $partner->id === $c->id ? 'active' : '' }}">
            <img src="{{ $c->avatar ?? 'https://i.pravatar.cc/48' }}" class="rounded-circle me-3" width="36" height="36" alt="avatar">
            <div>
              <div class="fw-semibold">{{ $c->name }}</div>
              <small class="text-muted">{{ $c->email }}</small>
            </div>
          </a>
        @endforeach
      </div>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-header bg-white fw-bold">@if($partner) Đang chat với: {{ $partner->name }} @else Chọn một khách hàng để chat @endif</div>
      <div id="adminChatBody" class="card-body" style="height:60vh; overflow-y:auto; background:#f8fafc;">
        @if($partner)
          @foreach($messages as $m)
            <div class="d-flex mb-3 {{ $m->sender_id === auth()->id() ? 'justify-content-end' : 'justify-content-start' }}">
              <div class="p-2 px-3 rounded-3 {{ $m->sender_id === auth()->id() ? 'bg-primary text-white' : 'bg-white' }} shadow-sm" style="max-width: 70%">
                <div class="small">{{ $m->content }}</div>
                <div class="text-end"><small class="text-muted">{{ $m->created_at->setTimezone('Asia/Ho_Chi_Minh')->format('H:i d/m/Y') }}</small></div>
              </div>
            </div>
          @endforeach
        @endif
      </div>
      <div class="card-footer bg-white">
        @if($partner)
        <form id="adminChatForm" class="d-flex gap-2">
          <input type="hidden" name="receiver_id" value="{{ $partner->id }}">
          <input type="text" name="content" class="form-control" placeholder="Nhập tin nhắn..." autocomplete="off">
          <button class="btn btn-primary"><i class="fas fa-paper-plane"></i></button>
        </form>
        @endif
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script src="https://js.pusher.com/8.2/pusher.min.js"></script>
<script>
@if($partner)
  console.log('[AdminChat] Init with partnerId =', {{ $partner->id }}, 'adminId =', {{ auth()->id() }});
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

  // Set để theo dõi tin nhắn đã hiển thị, tránh trùng lặp
  const processedMessages = new Set();
  
  // Chỉ sử dụng kênh private chính, loại bỏ các kênh dự phòng để tránh trùng lặp
  const privateChannel = pusher.subscribe('private-user.{{ auth()->id() }}');
  
  privateChannel.bind('pusher:subscription_succeeded', function(){
    console.log('[AdminChat] Subscribed to', 'private-user.{{ auth()->id() }}');
  });
  
  privateChannel.bind('pusher:subscription_error', function(status){
    console.error('[AdminChat] Subscription error:', status);
    // Nếu private channel lỗi, mới fallback sang public channel
    const fallbackChannel = pusher.subscribe('public-user.{{ auth()->id() }}');
    fallbackChannel.bind('message.sent', handleEvent);
  });

  function handleEvent(event){
    console.log('[AdminChat] Event message.sent:', event);
    
    // Tạo unique key cho tin nhắn để tránh trùng lặp
    const messageKey = `${event.message.id}_${event.message.sender_id}_${event.message.created_at}`;
    
    // Kiểm tra tin nhắn đã được xử lý chưa
    if (processedMessages.has(messageKey)) {
      console.log('[AdminChat] Message already processed, skipping:', messageKey);
      return;
    }
    
    // Chỉ hiện khi tin nhắn là từ khách đang mở
    if (Number(event.message.sender_id) === {{ $partner->id }}) {
      processedMessages.add(messageKey);
      appendMessage(event.message);
    }
  }
  
  // Chỉ bind một lần trên kênh private
  privateChannel.bind('message.sent', handleEvent);

  function appendMessage(message) {
    console.log('[AdminChat] Append message:', message);
    const isMine = Number(message.sender_id) === {{ auth()->id() }};
    const wrapper = document.createElement('div');
    wrapper.className = 'd-flex mb-3 ' + (isMine ? 'justify-content-end' : 'justify-content-start');
    wrapper.innerHTML = `
      <div class="p-2 px-3 rounded-3 ${isMine ? 'bg-primary text-white' : 'bg-white'} shadow-sm" style="max-width:70%">
        <div class="small">${message.content.replace(/</g,'&lt;')}</div>
        <div class="text-end"><small class="text-muted">${new Date().toLocaleString('vi-VN', {timeZone: 'Asia/Ho_Chi_Minh', hour: '2-digit', minute: '2-digit', day: '2-digit', month: '2-digit', year: 'numeric'})}</small></div>
      </div>
    `;
    const body = document.getElementById('adminChatBody');
    body.appendChild(wrapper);
    body.scrollTop = body.scrollHeight;
  }

  document.getElementById('adminChatForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const form = e.currentTarget;
    const fd = new FormData(form);
    console.log('[AdminChat] Sending message to receiver_id=', fd.get('receiver_id'));
    const res = await fetch('{{ route('chat.send') }}', {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'X-Requested-With': 'XMLHttpRequest' },
      body: fd
    });
    console.log('[AdminChat] Send response status:', res.status);
    const data = await res.json();
    console.log('[AdminChat] Send response json:', data);
    if (data.success) {
      appendMessage(data.data);
      form.content.value='';
    }
  });

  document.getElementById('adminChatBody').scrollTop = document.getElementById('adminChatBody').scrollHeight;
@endif
</script>
@endpush
@endsection


