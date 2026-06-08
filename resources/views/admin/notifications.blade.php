@extends('layouts.admin')

@section('title', 'Notifications')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 style="font-weight:900; color:#1A1A2E;">Notifications</h4>
    @if($notifications->isNotEmpty())
    <form method="POST" action="{{ route('admin.notifications.markAllRead') }}">
        @csrf
        <button type="submit" style="background:#f0f0f2; border:1px solid #E2E2E6; border-radius:8px; padding:8px 14px; font-size:12px; font-weight:700; cursor:pointer; font-family:'Barlow',sans-serif;">
            <i class="fa fa-check-double me-1"></i> Tout marquer comme lu
        </button>
    </form>
    @endif
</div>

@if($notifications->isEmpty())
    <div class="empty-state">
        <div class="empty-icon"><i class="fas fa-bell-slash"></i></div>
        <p class="empty-text">Aucune notification pour le moment.</p>
    </div>
@else
    <div style="background:#fff; border:1px solid #E2E2E6; border-radius:16px; overflow:hidden;">
        @foreach($notifications as $notif)
            @php
                $data     = $notif->data;
                $isUnread = is_null($notif->read_at);
                $isRamassage = isset($data['type']) && $data['type'] === 'ramassage';
                $icon     = $isRamassage ? 'fa-box' : 'fa-truck';
                $iconColor = $isRamassage ? '#f04e1a' : '#1A1A2E';
                $iconBg   = $isRamassage ? 'rgba(240,78,26,0.1)' : 'rgba(26,26,46,0.1)';
            @endphp
            <div style="display:flex; align-items:flex-start; gap:14px; padding:18px 24px; border-bottom:1px solid #F0F0F2; background:{{ $isUnread ? 'rgba(255,77,0,0.03)' : '#fff' }};">

                {{-- Icône --}}
                <div style="width:42px; height:42px; border-radius:10px; background:{{ $iconBg }}; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <i class="fa {{ $icon }}" style="color:{{ $iconColor }}; font-size:16px;"></i>
                </div>

                <div style="flex:1;">
                    <div style="font-size:14px; font-weight:{{ $isUnread ? '700' : '400' }}; color:#1A1A2E; margin-bottom:4px;">
                        {{ $data['message'] ?? 'Nouvelle notification' }}
                    </div>
                    @if($isRamassage)
                        <div style="font-size:12px; color:#888899; margin-bottom:2px;">
                            @if(isset($data['commercant'])) 👤 {{ $data['commercant'] }} @endif
                        </div>
                        <div style="font-size:12px; color:#888899; margin-bottom:2px;">
                            @if(isset($data['adresse'])) 📍 {{ $data['adresse'] }}@if(isset($data['ville'])) — {{ $data['ville'] }}@endif @endif
                        </div>
                        @if(isset($data['date_souhaitee']))
                        <div style="font-size:12px; color:#888899; margin-bottom:4px;">
                            📅 {{ $data['date_souhaitee'] }}
                        </div>
                        @endif
                    @endif
                    <div style="font-size:11px; color:#aaa;">
                        <i class="fa fa-clock" style="margin-right:4px;"></i>{{ $notif->created_at->diffForHumans() }}
                    </div>
                </div>

                <div style="display:flex; align-items:center; gap:8px; flex-shrink:0;">
                    @if($isUnread)
                        <span style="width:8px; height:8px; border-radius:50%; background:#f04e1a; display:inline-block;"></span>
                    @endif
                    <form method="POST" action="{{ route('admin.notifications.markRead', $notif->id) }}">
                        @csrf
                        <button type="submit" style="background:#f0f0f2; border:1px solid #E2E2E6; border-radius:8px; padding:6px 12px; font-size:11px; font-weight:700; cursor:pointer; font-family:'Barlow',sans-serif;">
                            <i class="fa fa-check"></i> Lu
                        </button>
                    </form>
                </div>

            </div>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $notifications->links() }}
    </div>
@endif
@endsection