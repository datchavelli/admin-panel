$(".tabcina").on("click",function(e){
    // console.log();
  let tab = $(this).attr("href");
  $(".tabcina").removeClass("active");
  $(".tab-pane").removeClass('active');
  $(tab).addClass("active");
  $(this).addClass("active");
});