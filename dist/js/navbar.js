(function() {
    var btn = document.getElementById('travioHamburger');
    var overlay = document.getElementById('travioOverlay');
    var body = document.body;

    function open() {
        body.classList.add('g-sidenav-pinned');
        overlay.classList.add('show');
        btn.classList.add('open');
    }

    function close() {
        body.classList.remove('g-sidenav-pinned');
        overlay.classList.remove('show');
        btn.classList.remove('open');
    }

    btn.addEventListener('click', function() {
        body.classList.contains('g-sidenav-pinned') ? close() : open();
    });
    overlay.addEventListener('click', close);
})();