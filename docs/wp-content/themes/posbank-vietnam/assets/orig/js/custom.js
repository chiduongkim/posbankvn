$(".open-video-modal").click(function(){
   var vid = $(this).attr("data-vid");
   if(vid) {
       var $videoModal = $("#pop-video");
       $("#pop-video iframe").attr("src", "https://www.youtube.com/embed/" + vid);
       $videoModal.addClass("ing");
       setTimeout(function () {
           $videoModal.addClass("on");
       }, 200);
   }
});
$(".close-video-modal").click(function(){
    var $videoModal = $("#pop-video");
    $videoModal.removeClass("on");
    setTimeout(function(){
        $videoModal.removeClass("ing");
    },500);
});

$('.hw-spec-btn-box>.hw-spec-btn1').click(function(){
    if($('.toggle-on').hasClass('hw-spec-rela')){
        $('.hw-spec-rela').removeClass('toggle-on')
        $('.hw-spec-rela').toggle()
        $('.hw-spec-btn2').find('i').removeClass('el-icon-arrow-up')
        $('.hw-spec-btn2').find('i').addClass('el-icon-arrow-down')
    }
    if($('.toggle-on').hasClass('hw-datasheet')){
        $('.hw-datasheet').removeClass('toggle-on')
        $('.hw-datasheet').toggle()
        $('.hw-spec-btn3').find('i').removeClass('el-icon-arrow-up')
        $('.hw-spec-btn3').find('i').addClass('el-icon-arrow-down')
    }

    if($('.hw-processor').hasClass('toggle-on')){
        $('.hw-processor').removeClass('toggle-on')
    }else{
        $('.hw-processor').addClass('toggle-on')
    }

   
    $('.hw-processor').slideToggle(280)
    if($(this).find('i').hasClass('el-icon-arrow-down')){
        $(this).find('i').removeClass('el-icon-arrow-down')
        $(this).find('i').addClass('el-icon-arrow-up')
    }else{
        $(this).find('i').removeClass('el-icon-arrow-up')
        $(this).find('i').addClass('el-icon-arrow-down')
    }

})

$('.hw-spec-btn-box>.hw-spec-btn2').click(function(){
    if($('.toggle-on').hasClass('hw-processor')){
        $('.hw-processor').removeClass('toggle-on')
        $('.hw-processor').toggle()
        $('.hw-spec-btn1').find('i').removeClass('el-icon-arrow-up')
        $('.hw-spec-btn1').find('i').addClass('el-icon-arrow-down')
    }

    if($('.toggle-on').hasClass('hw-datasheet')){
        $('.hw-datasheet').removeClass('toggle-on')
        $('.hw-datasheet').toggle()
        $('.hw-spec-btn3').find('i').removeClass('el-icon-arrow-up')
        $('.hw-spec-btn3').find('i').addClass('el-icon-arrow-down')
    }

    if($('.hw-spec-rela').hasClass('toggle-on')){
        $('.hw-spec-rela').removeClass('toggle-on')
    }else{
        $('.hw-spec-rela').addClass('toggle-on')
    }

    $('.hw-spec-rela').slideToggle(280)
    if($(this).find('i').hasClass('el-icon-arrow-down')){
        $(this).find('i').removeClass('el-icon-arrow-down')
        $(this).find('i').addClass('el-icon-arrow-up')
    }else{
        $(this).find('i').removeClass('el-icon-arrow-up')
        $(this).find('i').addClass('el-icon-arrow-down')
    }
    
})

$('.hw-spec-btn-box>.hw-spec-btn3').click(function(){
    if($('.toggle-on').hasClass('hw-processor')){
        $('.hw-processor').removeClass('toggle-on')
        $('.hw-processor').toggle()
        $('.hw-spec-btn1').find('i').removeClass('el-icon-arrow-up')
        $('.hw-spec-btn1').find('i').addClass('el-icon-arrow-down')
    }

    if($('.toggle-on').hasClass('hw-spec-rela')){
        $('.hw-spec-rela').removeClass('toggle-on')
        $('.hw-spec-rela').toggle()
        $('.hw-spec-btn2').find('i').removeClass('el-icon-arrow-up')
        $('.hw-spec-btn2').find('i').addClass('el-icon-arrow-down')
    }

    if($('.hw-datasheet').hasClass('toggle-on')){
        $('.hw-datasheet').removeClass('toggle-on')
    }else{
        $('.hw-datasheet').addClass('toggle-on')
    }

    $('.hw-datasheet').slideToggle(280)
    if($(this).find('i').hasClass('el-icon-arrow-down')){
        $(this).find('i').removeClass('el-icon-arrow-down')
        $(this).find('i').addClass('el-icon-arrow-up')
    }else{
        $(this).find('i').removeClass('el-icon-arrow-up')
        $(this).find('i').addClass('el-icon-arrow-down')
    }
    
})
