// =========================================================
// contract.js — Portal cliente: Mi Contrato
// Canvas de firma digital
// =========================================================

document.addEventListener('DOMContentLoaded', () => {
    const canvas = document.getElementById('firma-canvas');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    let drawing = false;

    // Ajusta resolución real del canvas al tamaño CSS visible
    function resizeCanvas() {
        const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
        canvas.width  = canvas.offsetWidth;
        canvas.height = canvas.offsetHeight;
        ctx.putImageData(imageData, 0, 0);
    }

    resizeCanvas();
    window.addEventListener('resize', resizeCanvas);

    // Obtiene posición relativa al canvas (mouse o touch)
    function getPos(e) {
        const rect = canvas.getBoundingClientRect();
        if (e.touches) {
            return {
                x: e.touches[0].clientX - rect.left,
                y: e.touches[0].clientY - rect.top,
            };
        }
        return { x: e.offsetX, y: e.offsetY };
    }

    function startDraw() { drawing = true; }

    function endDraw() {
        drawing = false;
        ctx.beginPath();
    }

    function draw(e) {
        if (!drawing) return;
        e.preventDefault();
        const pos = getPos(e);
        ctx.lineWidth   = 2;
        ctx.lineCap     = 'round';
        ctx.strokeStyle = '#000';
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
        ctx.beginPath();
        ctx.moveTo(pos.x, pos.y);
    }

    // Eventos mouse
    canvas.addEventListener('mousedown',  startDraw);
    canvas.addEventListener('mouseup',    endDraw);
    canvas.addEventListener('mouseleave', endDraw);
    canvas.addEventListener('mousemove',  draw);

    // Eventos touch
    canvas.addEventListener('touchstart', startDraw, { passive: false });
    canvas.addEventListener('touchend',   endDraw);
    canvas.addEventListener('touchmove',  draw,      { passive: false });

    // Botón limpiar
    document.getElementById('btn-limpiar').addEventListener('click', () => {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
    });

    // Recorta el canvas al área con contenido + padding interno
    function trimCanvas(c) {
        const context = c.getContext('2d');
        const imgData = context.getImageData(0, 0, c.width, c.height);
        const { data, width, height } = imgData;
        const padding = 20;

        let top = height, bottom = 0, left = width, right = 0;

        for (let y = 0; y < height; y++) {
            for (let x = 0; x < width; x++) {
                const alpha = data[(y * width + x) * 4 + 3];
                if (alpha > 0) {
                    if (y < top)    top    = y;
                    if (y > bottom) bottom = y;
                    if (x < left)   left   = x;
                    if (x > right)  right  = x;
                }
            }
        }

        if (top > bottom || left > right) return c.toDataURL('image/png');

        const cropX = Math.max(0, left   - padding);
        const cropY = Math.max(0, top    - padding);
        const cropW = Math.min(width,  right  - left + 1 + padding * 2);
        const cropH = Math.min(height, bottom - top  + 1 + padding * 2);

        const tmp    = document.createElement('canvas');
        tmp.width    = cropW;
        tmp.height   = cropH;
        const tmpCtx = tmp.getContext('2d');
        tmpCtx.fillStyle = '#ffffff';
        tmpCtx.fillRect(0, 0, cropW, cropH);
        tmpCtx.drawImage(c, cropX, cropY, cropW, cropH, 0, 0, cropW, cropH);

        return tmp.toDataURL('image/png');
    }

    // Botón firmar
    document.getElementById('btn-firmar').addEventListener('click', () => {
        const pixels     = ctx.getImageData(0, 0, canvas.width, canvas.height).data;
        const hasContent = pixels.some((val, i) => i % 4 === 3 && val > 0);

        if (!hasContent) {
            alert('Por favor firme en el recuadro antes de continuar.');
            return;
        }

        document.getElementById('input-firma').value = trimCanvas(canvas);
        document.getElementById('form-firma').submit();
    });
});