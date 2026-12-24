@props(['name'])
@php
    $paths = [
        'overview'=>'M3 3h7v10H3z M14 3h7v6h-7z M3 17h7v4H3z M14 13h7v8h-7z',
        'jobs'=>'M9 5H5v16h14V5h-4 M9 3h6v4H9z M9 14l2 2 4-5',
        'catalog'=>'M3 21V5l11-2v18M14 10h7v11H2M7 9h3M7 13h3M7 17h3',
        'calendar'=>'M3 5h18v16H3zM7 3v4m10-4v4M3 10h18M7 15h3',
        'plus'=>'M12 4v16M4 12h16',
        'quote'=>'M5 3h10l4 4v14H5zM14 3v6h5M9 13h6M9 17h4',
        'invoice'=>'M5 3h14v18l-4-2-3 2-3-2-4 2zM9 8h6M9 12h6',
        'team'=>'M15 21v-2a6 5 0 0 0-12 0v2M13 7a4 4 0 1 1-8 0 4 4 0 1 1 8 0M17 4a4 4 0 0 1 0 7m0 3q5 1 4 7',
        'stock'=>'M3 7l9-5 9 5v10l-9 5-9-5zM3 7l9 5 9-5M12 12v10M8 5l9 5',
        'more'=>'M5 9l7 7 7-7',
        'next'=>'M9 5l7 7-7 7',
        'clock'=>'M21 12a9 9 0 1 1-18 0 9 9 0 1 1 18 0M12 7v5l3 2',
        'alert'=>'M12 3L2 21h20zM12 10v4m0 3v.1',
        'snow'=>'M12 2v20M3 7l18 10M3 17L21 7M9 4l3 3 3-3M9 20l3-3 3 3M3 10l4-1-1-4M21 14l-4 1 1 4M6 19l1-4-4-1M18 5l-1 4 4 1',
    ];
@endphp
<svg aria-hidden="true" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round"><path d="{{ $paths[$name] }}"/></svg>
