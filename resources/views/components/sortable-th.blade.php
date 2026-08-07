@props(['column', 'label' => null, 'class' => ''])

@php
    $sort = request()->query('sort');
    $dir = request()->query('dir');
    $isActive = $sort === $column;
    $label = $label ?? ucwords(str_replace('_', ' ', $column));

    if (! $isActive) {
        $nextDir = 'asc';
    } elseif ($dir === 'asc') {
        $nextDir = 'desc';
    } elseif ($dir === 'desc') {
        $nextDir = null;
    } else {
        $nextDir = 'asc';
    }

    $query = request()->query();
    unset($query['page']);

    if ($nextDir === null) {
        unset($query['sort'], $query['dir']);
        $href = url()->current() . (count($query) ? '?' . http_build_query($query) : '');
    } else {
        $query['sort'] = $column;
        $query['dir'] = $nextDir;
        $href = url()->current() . '?' . http_build_query($query);
    }

    $thClass = trim('px-4 py-3 ' . $class . ' bb-sortable');
    if ($isActive) {
        $thClass .= $dir === 'asc' ? ' bb-sort-asc' : ' bb-sort-desc';
    }
@endphp

<th class="{{ $thClass }}" @if($isActive) aria-sort="{{ $dir === 'asc' ? 'ascending' : 'descending' }}" @endif>
    <a href="{{ $href }}">{{ $label }}</a>
</th>
