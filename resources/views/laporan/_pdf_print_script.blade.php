<script>
    /**
     * Memuat dokumen laporan ke iframe tersembunyi lalu memicu dialog cetak/PDF browser
     * langsung pada halaman aktif tanpa membuka tab baru.
     */
    function cetakPdfLangsung(event, url, triggerEl) {
        if (event) {
            event.preventDefault();
        }

        if (!triggerEl || triggerEl.dataset.loading === '1') {
            return;
        }

        const labelSpan = triggerEl.querySelector('span');
        const originalText = labelSpan ? labelSpan.textContent : '';

        triggerEl.dataset.loading = '1';
        triggerEl.style.opacity = '0.75';
        triggerEl.style.pointerEvents = 'none';
        if (labelSpan) {
            labelSpan.textContent = 'Menyiapkan PDF...';
        }

        const resetButton = function () {
            triggerEl.dataset.loading = '0';
            triggerEl.style.opacity = '';
            triggerEl.style.pointerEvents = '';
            if (labelSpan && originalText) {
                labelSpan.textContent = originalText;
            }
        };

        const existingFrame = document.getElementById('pdf-print-frame');
        if (existingFrame) {
            existingFrame.remove();
        }

        const iframe = document.createElement('iframe');
        iframe.id = 'pdf-print-frame';
        iframe.title = 'Pratinjau Cetak PDF';
        iframe.style.position = 'fixed';
        iframe.style.left = '-99999px';
        iframe.style.top = '0';
        iframe.style.width = '1200px';
        iframe.style.height = '900px';
        iframe.style.border = '0';
        iframe.style.opacity = '0';
        iframe.style.pointerEvents = 'none';

        iframe.onload = function () {
            resetButton();
            setTimeout(function () {
                try {
                    iframe.contentWindow.focus();
                    iframe.contentWindow.print();
                } catch (err) {
                    window.location.href = url;
                }
            }, 100);
        };

        iframe.onerror = function () {
            resetButton();
        };

        iframe.src = url;
        document.body.appendChild(iframe);
    }
</script>
