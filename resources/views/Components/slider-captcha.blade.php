<div class="captcha-container flex flex-col items-center">
    <div class="relative w-full overflow-hidden bg-gray-200 rounded-lg h-12">
        <div class="slider-track bg-green-500 rounded-lg absolute h-full z-10" style="width: 0;"></div>
        <div class="slider-handle bg-white rounded-lg shadow-lg absolute z-20 cursor-pointer flex items-center justify-center text-gray-700"
            style="left: 0; top: 50%; transform: translateY(-50%); width: 48px; height: 48px;">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </div>
        <div
            class="captcha-text absolute w-full h-full flex items-center justify-center z-0 text-sm font-bold text-gray-500">
            Geser untuk memverifikasi
        </div>
    </div>
    <input type="hidden" name="captcha_verified" value="0" id="captcha-input">
</div>

<style>
    .captcha-container {
        width: 100%;
        /* full mengikuti parent */
        margin-top: 1rem;
    }

    .captcha-container .relative {
        height: 45px;
        /* samakan tinggi dengan tombol */
        border-radius: 8px;
    }

    .slider-handle {
        width: 45px;
        /* kotak slider sama tinggi dengan bar */
        height: 45px;
        top: 50%;
        transform: translateY(-50%);
        transition: left 0.1s;
    }

    .slider-track {
        transition: width 0.1s;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.querySelector('.captcha-container');
        if (!container) return;

        const handle = container.querySelector('.slider-handle');
        const track = container.querySelector('.slider-track');
        const input = container.querySelector('#captcha-input');
        const text = container.querySelector('.captcha-text');

        let isDragging = false;
        let startX = 0;

        handle.addEventListener('mousedown', (e) => {
            isDragging = true;
            startX = e.clientX - handle.getBoundingClientRect().left;
            document.body.style.userSelect = 'none';
        });

        document.addEventListener('mousemove', (e) => {
            if (!isDragging) return;

            let newLeft = e.clientX - startX - container.getBoundingClientRect().left;
            const maxLeft = container.clientWidth - handle.clientWidth;

            if (newLeft < 0) newLeft = 0;
            if (newLeft > maxLeft) newLeft = maxLeft;

            handle.style.left = newLeft + 'px';
            track.style.width = (newLeft + handle.clientWidth) + 'px';

            if (newLeft >= maxLeft) {
                input.value = "1";
                track.classList.replace('bg-green-500', 'bg-blue-500');
                text.textContent = "Verifikasi berhasil!";
                text.classList.replace('text-gray-500', 'text-white');
                isDragging = false;
                handle.style.pointerEvents = 'none';
            }
        });

        document.addEventListener('mouseup', () => {
            if (isDragging) {
                isDragging = false;
                document.body.style.userSelect = 'auto';

                if (input.value !== "1") {
                    handle.style.left = '0';
                    track.style.width = '0';
                }
            }
        });
    });
</script>
