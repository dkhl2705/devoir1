let visible = true;

setInterval(() => {
  const p1 = document.getElementById('para1');
  const p2 = document.getElementById('para2');

  if (visible) {
    p1.style.opacity = 0;
    p2.style.opacity = 1;
    setTimeout(() => {
      p1.style.display = 'none';
      p2.style.display = 'block';
    }, 800);
  } else {
    p2.style.opacity = 0;
    p1.style.opacity = 1;
    setTimeout(() => {
      p2.style.display = 'none';
      p1.style.display = 'block';
    }, 800);
  }

  visible = !visible;
}, 10000); // change chaque 3 secondes


