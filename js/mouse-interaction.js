document.addEventListener('DOMContentLoaded', () => {
    const blobs = document.querySelectorAll('.wave-blob');
    const waveBg = document.querySelector('.wave-bg');
  
    
    //
    document.addEventListener('mousemove', (e) => {
        const x = e.clientX;
        const y = e.clientY;
        
      
        if (waveBg) {
            waveBg.style.setProperty('--mouse-x', `${x}px`);
            waveBg.style.setProperty('--mouse-y', `${y}px`);
        }

        
        blobs.forEach((blob, index) => {
            const speed = (index + 1) * 0.02; // Movement factor
            const xOffset = (window.innerWidth / 2 - x) * speed;
            const yOffset = (window.innerHeight / 2 - y) * speed;
            
            // We set these as CSS variables on the blob itself
            blob.style.setProperty('--parallax-x', `${xOffset}px`);
            blob.style.setProperty('--parallax-y', `${yOffset}px`);
        });
    });
});
