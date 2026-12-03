(function () {
  'use strict';
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  // Mobile menu
  var burger = $('#burger'), menu = $('#menu');
  if (burger && menu) burger.addEventListener('click', function () { menu.classList.toggle('open'); });

  // Search tabs (Hotels / Near Airport / Near Metro)
  $$('.search .tab').forEach(function (t) {
    t.addEventListener('click', function () {
      $$('.search .tab').forEach(function (x) { x.classList.remove('on'); });
      t.classList.add('on');
      var near = $('#near'); if (near) near.value = t.dataset.near || '';
    });
  });

  // Check-out must be after check-in
  function fixDates() {
    var ci = $('#checkin'), co = $('#checkout');
    if (!ci || !co || !ci.value) return;
    var d = new Date(ci.value); d.setDate(d.getDate() + 1);
    var min = d.toISOString().slice(0, 10);
    co.min = min;
    if (!co.value || co.value < min) co.value = min;
  }
  $$('#checkin').forEach(function (el) { el.addEventListener('change', function () { fixDates(); updateTotal(); }); });
  $$('#checkout').forEach(function (el) { el.addEventListener('change', updateTotal); });

  // Homepage featured filter
  $$('#ffilter .fb[data-f]').forEach(function (b) {
    b.addEventListener('click', function () {
      $$('#ffilter .fb[data-f]').forEach(function (x) { x.classList.remove('on'); });
      b.classList.add('on');
      var f = b.dataset.f;
      $$('#fgrid .gi').forEach(function (g) {
        var show = f === 'all' || g.dataset.area === f || (' ' + g.dataset.tags + ' ').indexOf(' ' + f + ' ') > -1;
        g.classList.toggle('hide', !show);
      });
    });
  });

  // Favourites (saved in this browser)
  var favs = [];
  try { favs = JSON.parse(localStorage.getItem('hm_favs') || '[]'); } catch (e) {}
  $$('.heart[data-fav]').forEach(function (h) {
    if (favs.indexOf(h.dataset.fav) > -1) { h.classList.add('on'); h.textContent = '♥'; }
    h.addEventListener('click', function (ev) {
      ev.preventDefault();
      var i = favs.indexOf(h.dataset.fav);
      if (i > -1) { favs.splice(i, 1); h.classList.remove('on'); h.textContent = '♡'; }
      else { favs.push(h.dataset.fav); h.classList.add('on'); h.textContent = '♥'; }
      try { localStorage.setItem('hm_favs', JSON.stringify(favs)); } catch (e) {}
    });
  });

  // Hotel page: room selection + live total
  function inr(n) { return '₹' + Math.round(n).toLocaleString('en-IN'); }
  function updateTotal() {
    var form = $('#roomForm'); if (!form) return;
    var r = $('input[name=room]:checked', form);
    var ci = $('#checkin'), co = $('#checkout'), qty = $('#roomsQty');
    var nights = Math.max(1, Math.round((new Date(co.value) - new Date(ci.value)) / 86400000) || 1);
    var rooms = parseInt(qty.value, 10) || 1;
    $('#bbNights').textContent = nights;
    $('#bbRooms').textContent = rooms;
    $('#bbTotal').textContent = inr((parseInt(r.dataset.price, 10) || 0) * nights * rooms);
  }
  $$('#roomForm input[name=room]').forEach(function (r) {
    r.addEventListener('change', function () {
      $$('#roomForm .room').forEach(function (x) { x.classList.remove('sel'); });
      r.closest('.room').classList.add('sel');
      updateTotal();
    });
  });
  var rq = $('#roomsQty'); if (rq) rq.addEventListener('change', updateTotal);

  // Listing page: mobile filter drawer
  var of = $('#openFilters'), fl = $('#filters');
  if (of && fl) {
    of.addEventListener('click', function () { fl.classList.toggle('open'); });
    document.addEventListener('click', function (e) {
      if (fl.classList.contains('open') && !fl.contains(e.target) && e.target !== of) fl.classList.remove('open');
    });
  }
})();
