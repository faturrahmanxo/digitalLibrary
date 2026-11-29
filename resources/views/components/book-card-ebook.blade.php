@props(['book', 'href' => null])

@php
    $href = $href ?? route('books.show', $book);
@endphp

<x-book-card :book="$book" :href="$href" {{ $attributes }} />
