let app = document.getElementById('typewriter');
 
let typewriter = new Typewriter(app, {
  loop: true,
  delay: 75,
});
 
typewriter
  .pauseFor(2500)
  .typeString('Danza, el arte de conocer')
  .pauseFor(200)
  .deleteChars(10)
  .start();

// Animacion de footer

  var footer =$('footer .logo');
  $(window).scroll(function() {
    
     if($(window).scrollTop() + $(window).height() > $(document).height() - 100) {
       
         $(logoElement).addClass('show');
       
     } else if($(logoElement).hasClass('show') && $(window).scrollTop() + $(window).height() > $(document).height() - 150) {
       
        $(logoElement).removeClass('show');
       
     }
  });