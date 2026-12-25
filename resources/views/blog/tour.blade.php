{{-- The one tour card inside a post's text. $photo is false when the card photo is the post's own. --}}
<aside class="post__tour" aria-label="A tour for this trip">
    <p class="post__tour-label">A private tour for this trip</p>
    <x-tour-card :tour="$tour" :photo="$photo" />
</aside>
