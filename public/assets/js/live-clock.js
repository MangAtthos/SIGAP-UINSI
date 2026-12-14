(function () {
    'use strict';

    const clocks = document.querySelectorAll('[data-live-clock]');

    if (clocks.length === 0) {
        return;
    }

    const formatter = new Intl.DateTimeFormat('en-GB', {
        timeZone: 'Asia/Makassar',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hourCycle: 'h23',
    });

    function render() {
        const value = formatter.format(new Date());

        clocks.forEach(function (clock) {
            clock.textContent = value;
        });
    }

    render();
    window.setInterval(render, 1000);
})();
