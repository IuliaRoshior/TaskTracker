/* Keep the original fields as ISO values for PHP and app.js. */
(() => {
  'use strict';
  if (!window.HTMLDialogElement || !HTMLDialogElement.prototype.showModal) return;
  const date = (y,m,d) => new Date(y,m,d,12);
  const pad = n => String(n).padStart(2,'0');
  const iso = d => [String(d.getFullYear()).padStart(4,'0'),pad(d.getMonth()+1),pad(d.getDate())].join('-');
  const parse = s => s ? new Date(s+'T12:00:00') : null;
  const first = d => date(d.getFullYear(),d.getMonth(),1);
  const add = (d,n) => date(d.getFullYear(),d.getMonth(),d.getDate()+n);
  const mondayIndex = d => (d.getDay()+6)%7;
  function shiftMonth(d,n) {
    const m = d.getMonth()+n, y = d.getFullYear();
    return date(y,m,Math.min(d.getDate(),date(y,m+1,0).getDate()));
  }
  const format = opts => new Intl.DateTimeFormat('en-GB',opts);
  const short = format({day:'numeric',month:'short',year:'numeric'});
  const full = format({dateStyle:'full'});
  const month = format({month:'long',year:'numeric'});
  const dialog = document.createElement('dialog');
  dialog.className = 'diary-picker';
  dialog.id = 'diaryPicker';
  dialog.lang = 'en';
  dialog.setAttribute('aria-labelledby','diaryMonth');
  dialog.innerHTML = `
    <div class="dp-head">
      <button type="button" aria-label="Previous month" data-step="-1">‹</button>
      <h3 id="diaryMonth" aria-live="polite"></h3>
      <button type="button" aria-label="Next month" data-step="1">›</button>
    </div>
    <div class="dp-week" aria-hidden="true"><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span><span>Su</span></div>
    <div class="dp-days" role="group" aria-label="Choose a date"></div>
    <div class="dp-foot"><button type="button" data-today>Today</button><button type="button" data-cancel>Cancel</button></div>`;
  document.body.append(dialog);
  // Backdrop events target the dialog itself, as do clicks on its padding.
  for (const modal of document.querySelectorAll('dialog.diary-picker, dialog.edit-dialog')) {
    const outside = event => {
      const box = modal.getBoundingClientRect();
      return event.target === modal && (event.clientX < box.left || event.clientX > box.right ||
        event.clientY < box.top || event.clientY > box.bottom);
    };
    let startedOutside = false;
    modal.addEventListener('pointerdown', event => { startedOutside = outside(event); });
    modal.addEventListener('click', event => {
      if (startedOutside && outside(event)) modal.close();
      startedOutside = false;
    });
  }
  const grid = dialog.querySelector('.dp-days');
  let input, cursor;
  function draw(focus = false) {
    dialog.querySelector('h3').textContent = month.format(cursor);
    const start = first(cursor);
    const days = date(start.getFullYear(),start.getMonth()+1,0).getDate();
    const today = iso(new Date());
    grid.replaceChildren();
    for (let i=0; i<days; i++) {
      const d = add(start,i);
      const b = document.createElement('button');
      b.type = 'button';
      b.dataset.date = iso(d);
      b.textContent = String(i+1);
      b.setAttribute('aria-label',full.format(d));
      b.setAttribute('aria-pressed',String(input.value === iso(d)));
      if (iso(d) === today) b.setAttribute('aria-current','date');
      if (!i) b.style.gridColumnStart = String(mondayIndex(start)+1);
      b.tabIndex = d.getDate() === cursor.getDate() ? 0 : -1;
      grid.append(b);
    }
    if (focus) grid.querySelector('[tabindex="0"]').focus();
  }
  function select(value) {
    input.value = value;
    input.dispatchEvent(new Event('input',{bubbles:true}));
    input.dispatchEvent(new Event('change',{bubbles:true}));
    dialog.close();
  }
  dialog.addEventListener('click', e => {
    const b = e.target.closest('button');
    if (!b) return;
    if (b.dataset.step) {
      cursor = shiftMonth(cursor,Number(b.dataset.step));
      draw();
    } else if (b.dataset.date) select(b.dataset.date);
    else if (b.hasAttribute('data-today')) select(iso(new Date()));
    else dialog.close();
  });
  grid.addEventListener('keydown', e => {
    const delta = {ArrowLeft:-1,ArrowRight:1,ArrowUp:-7,ArrowDown:7};
    if (Object.hasOwn(delta,e.key)) cursor = add(cursor,delta[e.key]);
    else if (e.key==='PageUp' || e.key==='PageDown') cursor = shiftMonth(cursor,e.key==='PageUp'?-1:1);
    else return;
    e.preventDefault();
    draw(true);
  });
  for (const id of ['newDate','editTaskDate','due_date']) {
    const field = document.getElementById(id);
    if (!field) continue;
    const initial = field.value;
    field.type = 'hidden';
    field.value = initial;
    const trigger = document.createElement('button');
    trigger.type = 'button';
    trigger.className = 'diary-date';
    trigger.id = id+'Picker';
    trigger.setAttribute('aria-haspopup','dialog');
    trigger.setAttribute('aria-controls',dialog.id);
    const label = document.querySelector('label[for="'+id+'"]');
    if (label) label.htmlFor = trigger.id;
    field.after(trigger);
    function sync() {
      const d = parse(field.value);
      trigger.textContent = d && Number.isFinite(d.getTime()) ? short.format(d) : 'Select date';
      trigger.setAttribute('aria-label','Due date: '+trigger.textContent);
    }
    // Hidden input values reflect their attributes, including app.js assignments.
    new MutationObserver(sync).observe(field,{attributes:true,attributeFilter:['value']});
    sync();
    trigger.onclick = () => {
      input = field;
      cursor = parse(field.value);
      if (!cursor || !Number.isFinite(cursor.getTime())) cursor = new Date();
      draw();
      dialog.showModal();
      grid.querySelector('[tabindex="0"]').focus();
    };
  }
})();
