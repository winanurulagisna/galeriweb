@extends('public.layouts.app')

@section('title', 'Agenda Sekolah - SMKN 4 KOTA BOGOR')

@section('styles')
    <!-- FullCalendar CSS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/main.min.css" rel="stylesheet">
    <style>
        /* Calendar card aesthetics */
        #calendar-card { border: 1px solid #e5e7eb; }
        .fc .fc-toolbar-title { font-weight: 800; color: #023859; font-size: 1.1rem; }
        .fc .fc-button { border-radius: 8px; }
        .fc .fc-daygrid-event { border-radius: 6px; }
        .fc .fc-col-header-cell-cushion { padding: 6px 0; }
        /* Make calendar slightly more compact */
        #calendar-card .fc .fc-toolbar.fc-header-toolbar { padding: 4px 0; }
        #calendar-card .fc .fc-button { padding: .3rem .5rem; font-size: .8rem; }
        #calendar-card .fc { font-size: .85rem; }
        /* Event card constraints */
        .agenda-card { max-width: 900px; margin-left: auto; margin-right: auto; }
        .agenda-img { height: 160px; position: relative; overflow: hidden; }
        .agenda-img img { transition: transform .35s ease; }
        .agenda-card:hover .agenda-img img { transform: scale(1.03); }
        .agenda-overlay { position:absolute; inset:0; background: linear-gradient(180deg, rgba(2,56,89,0.0) 55%, rgba(2,56,89,0.35) 100%); pointer-events:none; }
        .agenda-chips { position:absolute; left:12px; bottom:10px; display:flex; align-items:center; gap:8px; }
        .agenda-badge { background:#3b82f6; color:#fff; padding:6px 10px; border-radius:9999px; font-size:.75rem; font-weight:600; box-shadow:0 6px 16px rgba(59,130,246,.25); }
        .agenda-meta { display:inline-flex; align-items:center; gap:6px; color:#e5eef5; background:rgba(2,56,89,.45); padding:6px 10px; border-radius:9999px; font-size:.72rem; backdrop-filter:saturate(120%) blur(2px); }
        @media (min-width: 640px) { .agenda-img { height: 180px; } }
        @media (min-width: 768px) { .agenda-img { height: 200px; } }
        @media (min-width: 1024px) { .agenda-img { height: 220px; } }
    </style>
@endsection

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="text-center mb-6">
        <h1 class="text-2xl md:text-3xl font-bold mb-2 text-[#023859]">Agenda & Acara Sekolah</h1>
        <p class="text-sm md:text-base text-gray-600 max-w-2xl mx-auto">Jadwal kegiatan dan acara penting SMKN 4 KOTA BOGOR</p>
    </div>

    

    <!-- Interactive Calendar -->
    <div id="calendar-card" class="bg-white rounded-2xl shadow-sm border border-gray-100 mb-10 overflow-hidden max-w-5xl mx-auto">
        <div class="p-3 md:p-4">
            <div id="calendar"></div>
        </div>
    </div>

    @php $hasPhotos = isset($acaraPhotos) && $acaraPhotos->count() > 0; @endphp
    @if($hasPhotos)
    <!-- Foto Acara Sekolah: 4-column photo grid -->
    <div class="mt-10">
        <h2 class="text-xl md:text-2xl font-bold text-[#023859] mb-4">Foto Acara Sekolah</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($acaraPhotos as $photo)
                @php
                    $file = $photo->file ?? null;
                    $src = $file ? (\Illuminate\Support\Str::startsWith($file, ['http','/']) ? $file : Storage::url($file)) : asset('images/default-gallery.jpg');
                    $album = $photo->gallery;
                    $title = $photo->judul ?: ($album?->title ?? 'Foto Acara Sekolah');
                    $desc = $album && $album->description ? strip_tags($album->description) : null;
                    if ($desc) { $desc = \Illuminate\Support\Str::limit(trim($desc), 100); }
                @endphp
                <a href="{{ $album ? route('gallery.show', $album) : '#' }}" class="block group">
                    <div class="rounded-xl overflow-hidden bg-gray-200 shadow-sm">
                        <div style="width:100%; height:0; padding-bottom:75%; position:relative;">
                            <img src="{{ $src }}" alt="{{ $title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform" style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover;">
                        </div>
                    </div>
                    <div class="mt-2">
                        <div class="text-sm font-semibold text-gray-800 line-clamp-2">{{ $title }}</div>
                        @if($desc)
                            <p class="text-xs text-gray-600 mt-1 line-clamp-2">{{ $desc }}</p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </div>
    @endif

    
</div>
<!-- FullCalendar JS (Global Bundle) and Initialization -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        if (!calendarEl) return;

        var events = [
            @if(isset($agenda))
                @foreach($agenda as $e)
                {
                    title: @json($e->judul ?? 'Agenda'),
                    start: @json($e->start_at ?? $e->start_date ?? $e->tanggal_mulai ?? $e->tanggal ?? ($e->created_at ? $e->created_at->toDateString() : null)),
                    end: @json($e->end_at ?? $e->end_date ?? $e->tanggal_selesai ?? null),
                },
                @endforeach
            @endif
        ];

        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            height: 'auto',
            locale: 'id',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,listWeek'
            },
            navLinks: true,
            nowIndicator: true,
            dayMaxEventRows: true,
            events: events,
            eventTimeFormat: { hour: '2-digit', minute: '2-digit', meridiem: false },
        });

        calendar.render();
    });
</script>
@endsection
