// Calculate discount badges for product prices
(function(){
    function parsePrice(text){
        if(!text) return 0;
        // keep digits and decimal separators
        const num = String(text).replace(/[^0-9,.]/g,'').replace(',','.');
        return parseFloat(num) || 0;
    }

    document.querySelectorAll('.para3').forEach(function(p){
        const oldEl = p.querySelector('.old-price');
        const curEl = p.querySelector('.current-price');
        const badge = p.querySelector('.discount-badge');
        if(!oldEl || !curEl || !badge) return;
        const oldP = parsePrice(oldEl.textContent);
        const curP = parsePrice(curEl.textContent);
        if(oldP > curP){
            const percent = Math.round((oldP - curP)/oldP*100);
            badge.textContent = '-' + percent + '%';
            badge.style.display = 'inline-block';
        } else {
            badge.style.display = 'none';
        }
    });
})();

// Hover swap: reveal images that were set display:none when hovering the original
(function(){
    document.querySelectorAll('.image-wrap').forEach(function(wrap){
        const imgs = Array.from(wrap.querySelectorAll('img'));
        if(imgs.length < 2) return; // nothing to swap

        // find the one that's visible by default (not display:none) and the hidden ones
        const visibleIndex = imgs.findIndex(i => i.style.display !== 'none');
        const hiddenIndexes = imgs.map((i,idx)=> ({i,idx})).filter(x=>x.i.style.display === 'none').map(x=>x.idx);

        // ensure visible class state matches CSS
        imgs.forEach((img,idx)=> img.classList.toggle('visible', idx === visibleIndex));

        wrap.addEventListener('mouseenter', function(){
            if(hiddenIndexes.length === 0) return;
            // show the first hidden image
            imgs.forEach(img=> img.classList.remove('visible'));
            imgs[hiddenIndexes[0]].classList.add('visible');
        });

        wrap.addEventListener('mouseleave', function(){
            // revert to original visible
            imgs.forEach(img=> img.classList.remove('visible'));
            if(visibleIndex >= 0) imgs[visibleIndex].classList.add('visible');
        });
    });
})();