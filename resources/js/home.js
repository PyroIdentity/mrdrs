/* Live greeting & date */
(function () {
    const now = new Date();
    const h = now.getHours();
    let greet = h < 12 ? 'Good Morning' : h < 17 ? 'Good Afternoon' : 'Good Evening';
    document.getElementById('timeGreeting').textContent = greet;
    document.querySelector('.hero h1').innerHTML = `${greet.split(' ').slice(1).join(' ')}, <span>${loggedInUser}.</span>`;

    const opts = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    document.getElementById('liveDate').textContent = '' + now.toLocaleDateString('en-PH', opts);
})();