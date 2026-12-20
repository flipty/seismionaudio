// interface.js
var seismion = {
  hamburger: function() {
    console.log('hamb');
    var $toggler = $('a.nav-trigger');
    $navbar = $('header div.navigation');
    $toggler.on('click', function(e) {
      console.log('hamb!');
      $(this).toggleClass('inactive');
      $navbar.toggleClass('desktop-only');
      // var $hamburger = $(this).find('a.hamburger');
      // $hamburger.toggleClass('active');
      // $navbar.toggleClass('show');
      // console.log($navbar);
      // event.preventDefault();
    });
  }

}

$(document).ready(function() {
  console.log('seismion.js'); 
  // seismion.headerScroll();
  seismion.hamburger();
});
