document.addEventListener('DOMContentLoaded', () => {
  // Etichetă tip cursor cu numele utilizatorului
  const name = document.body.dataset.name || 'Oaspete';
  if (window.matchMedia('(pointer: fine)').matches) {
    const tag = document.createElement('div');
    tag.className = 'cursor-tag';
    tag.textContent = name;         
    document.body.appendChild(tag);

    let x = 0, y = 0, frame = false;
    document.addEventListener('mousemove', (e) => {
      x = e.clientX; y = e.clientY;
      tag.style.opacity = '1';
      if (!frame) {
        frame = true;
        requestAnimationFrame(() => {
          tag.style.transform = `translate(${x + 14}px, ${y + 14}px)`;
          frame = false;
        });
      }
    });
    document.addEventListener('mouseleave', () => { tag.style.opacity = '0'; });
  }

  //Contor de caractere pentru câmpurile cu data-counter
  document.querySelectorAll('[data-counter]').forEach((field) => {
    const max = field.maxLength;
    const info = document.createElement('small');
    info.className = 'counter';
    field.insertAdjacentElement('afterend', info);
    const update = () => { info.textContent = `${field.value.length} / ${max}`; };
    field.addEventListener('input', update);
    update();
  });

  // „Arată parola”
  document.querySelectorAll('input[type="password"]').forEach((field) => {
    const label = document.createElement('label');
    label.className = 'show-pass';
    const box = document.createElement('input');
    box.type = 'checkbox';
    label.append(box, ' Arată parola');
    field.insertAdjacentElement('afterend', label);
    box.addEventListener('change', () => {
      field.type = box.checked ? 'text' : 'password';
    });
  });
});