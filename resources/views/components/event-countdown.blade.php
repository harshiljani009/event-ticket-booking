<div class="countdown p-2 bg-gray-100 rounded text-center">
    <p class="text-gray-700">Event starts in:</p>
    <div id="countdown-{{ md5($eventDate) }}" class="text-xl font-bold"></div>
</div>

<script>
    const countdownDate = new Date("{{ $eventDate }}").getTime();
    const countdownEl = document.getElementById("countdown-{{ md5($eventDate) }}");

    const x = setInterval(function() {
        const now = new Date().getTime();
        const distance = countdownDate - now;

        if (distance < 0) {
            clearInterval(x);
            countdownEl.innerHTML = "Event Started!";
            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        countdownEl.innerHTML = days + "d " + hours + "h " + minutes + "m " + seconds + "s";
    }, 1000);
</script>
