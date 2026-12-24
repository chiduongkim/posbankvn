
$(function(){
    common.calendar();
    common.etcEvt();

});

var TOUCH = "ontouchstart" in window;
var tevent = '';
if (TOUCH){
    tevent = "touchend";
}else{
    tevent = "click";
}


common = {
    calendar:function(){
        $(".datepicker").datepicker({
            dateFormat: "yy-mm-dd"
        });
    },
    etcEvt:function(){
        // Throttled in main.js via passive requestAnimationFrame

        $("body").on("click", ".topbtn a", function(ev){
            $("html, body").stop().animate({scrollTop:0},500);
        });

        $("body").on("click", ".btn-search", function(ev){
            $(".search-layer-wrap").addClass("on")
        });
        $("body").on("click", ".search-close", function(ev){
            $(".search-layer-wrap").removeClass("on")
        });


        $("body").on("click", ".btn-total-nav", function(ev){
            //$(this).addClass("on");
            $(".mob-menu-wrap").addClass("on");
        });
        $("body").on("click", ".btn-mob-close", function(ev){
            //$(this).removeClass("on")
            $(".mob-menu-wrap").removeClass("on");
        });
        $("body").on("click", ".btn-mob-search", function(ev){
            //$(this).removeClass("on")
            $(".search-layer-wrap").addClass("on");
        });
        $("body").on("click", ".btn-mob-search-close", function(ev){
            //$(this).removeClass("on")
            $(".search-layer-wrap").removeClass("on");
        });
        $("body").on("click", ".mob-gnb-list a", function(ev){
            //$(this).removeClass("on")
            var _id = $(this).attr("data-id");
            $(".mob-submenu-wrap ul").removeClass("on");
            $("#"+_id).addClass("on");
            $(".mob-submenu-wrap").addClass("on");
        });
        $("body").on("click", ".btn-sb-prev, .btn-sb-close", function(ev){
            $(".mob-submenu-wrap").removeClass("on");
        });
        $("body").on("click", ".btn-sb-search", function(ev){
            //$(this).removeClass("on")
            $(".search-layer-wrap").addClass("on");
        });

        $("body").on("click", ".list-btn-wrap .btn-toggle", function(ev){
            var ck = $(this).hasClass("on");
            if(ck){
                $(this).removeClass("on");
            }else{
                var n = $(".list-btn-wrap .btn-toggle.on").length;
                if(n > 2){
                    alert("제품 3개까지만 선택하실수 있습니다.");
                }else{
                    $(this).addClass("on");
                }

            }
        });

        $("body").on("click", ".download-result-wrap .tit", function(ev){
            var ck = $(this).hasClass("on");
            if(ck){
                $(this).removeClass("on");
                $(this).parents("tr").eq(0).removeClass("on");
            }else{
                $(this).addClass("on");
                $(this).parents("tr").eq(0).addClass("on");
            }
        });
        $("body").on("click", ".btn-eye", function(ev){
            var ck = $(this).hasClass("on");
            if(ck){
                $(this).removeClass("on");
                $(this).prev("input").attr("type", "password");
            }else{
                $(this).addClass("on");
                $(this).prev("input").attr("type", "text");
            }
        });
        $("body").on(tevent, ".spec-rela dl dt", function(ev){
            var ck = $(this).hasClass("on");
            if(ck){
                $(this).removeClass("on");
            }else{
                $(this).addClass("on");
            }
        });
		//l.dep01-list>li>a
		$("body").on(tevent, ".dep01-list>li:eq(1)>a", function(ev){
            $(".dep01-list>li>a").removeClass("on");
			$(".dep02-list>li>a").removeClass("on");
            $(this).addClass("on");
        });
		$("body").on(tevent, ".dep02-list>li>a", function(ev){
            $(".dep01-list>li>a").removeClass("on");
			$(".dep02-list>li>a").removeClass("on");
            $(this).addClass("on");
        });
		$("body").on("click", ".mob-dep01-list>li>a", function(ev){
            var ck = $(this).hasClass("on");
			if(ck){
				$(this).removeClass("on");
			}else{
				$(this).addClass("on");
			}
        });
		$("body").on("click", ".mob-dep02-list>li>a", function(ev){
			var ck = $(this).hasClass("on");
			if(ck){
				$(this).removeClass("on");
			}else{
				$(this).addClass("on");
			}
        });








        $("body").on("touchend", ".category-type .rela .lnb-wrap dl dt", function(ev){
            var ck = $(this).hasClass("on");
            if(ck){
                $(this).removeClass("on");
            }else{
                $(".category-type .rela .lnb-wrap dl dt").removeClass("on");
                $(this).addClass("on")
            }
        });
        $("body").on("click", ".rd-item a", function(ev){
            $(".rd-item a").removeClass("on");
            $(this).addClass("on");
            $(".rd-area").removeClass("on");
            var _id = $(this).attr("data-id");
            $("#"+_id).addClass("on");
        });
        $(document).ready(function() {
            // $(".pos-header .rela .pos-select-menu > a").addClass('on');
            var w = $(".pos-header .rela .pos-select-menu>a span").width()+40;
            $(".pos-header .rela .pos-select-menu .pos-rs-list ul").css("width", w+"px");
            $(window).resize(function() {
                w = $(".pos-header .rela .pos-select-menu>a span").width()+40;
                $(".pos-header .rela .pos-select-menu .pos-rs-list ul").css("width", w+"px");
            });
        });
        $("body").on("click", ".pos-header .rela .pos-select-menu>a", function(ev){
            var w = $(".pos-header .rela .pos-select-menu>a span").width()+40;
            $(".pos-header .rela .pos-select-menu .pos-rs-list ul").css("width", w+"px");
            $(this).toggleClass('on');
        });
        // Handled in main.js passive scroll loop
        $("body").on("click", ".pos-header .rela .pos-tabs-menu ul li a[data-id='features']", function(){
            $(".pos-header .rela .pos-tabs-menu ul li a").removeClass("on");
            $(this).addClass("on");
            $(".pos-tabarea").removeClass("on");
            var _id = $(this).attr("data-id");
            $("#"+_id).addClass("on");
        });
        $("body").on("click", ".pos-header .rela .pos-tabs-menu ul li a[data-id='spec']", function(){
            $(".pos-header .rela .pos-tabs-menu ul li a").removeClass("on");
            $(this).addClass("on");
            $(".pos-tabarea").removeClass("on");
            var _id = $(this).attr("data-id");
            $("#"+_id).addClass("on");
        });
        $("body").on("click", ".pos-header .rela .pos-tabs-menu ul li a[data-id='download']", function(){
            $(".pos-header .rela .pos-tabs-menu ul li a").removeClass("on");
            $(this).addClass("on");
            $(".pos-tabarea").removeClass("on");
            $("#download").addClass("on");
        });
        $("body").on("click", ".page-tabs a", function(){
            var href = $(this).attr("href") || "";
            if (href && href.indexOf("javascript") === -1 && href.charAt(0) !== "#") {
                return;
            }
            $(".page-tabs a").removeClass("on");
            $(this).addClass("on");
            $(".page-area").removeClass("on");
            var _id = $(this).attr("data-id");
            if (_id) $("#"+_id).addClass("on");
        });
        $("body").on("click", ".pop-close", function(){
            $(this).parents(".dialog").eq(0).removeClass("on");
        });

        $("body").on("click", ".ico-tabs-wrap a", function(){
            $(".ico-tabs-wrap a").removeClass("on");
            $(this).addClass("on");
            $(".page-area").removeClass("on");
            var _id = $(this).attr("data-id");
            $("#"+_id).addClass("on");
        });
        $("body").on("click", ".toggle-list dt a", function(){
            var ck = $(this).hasClass("on");
            if(ck){
                $(this).removeClass("on");
                $(this).parents("dt").eq(0).next("dd").removeClass("on");
            }else{
                $(this).addClass("on");
                $(this).parents("dt").eq(0).next("dd").addClass("on");
            }
        });




    },
    popOpen:function(o){
        $(o).addClass("ing");
        setTimeout(function(){
            $(o).addClass("on");
        },200);
    },
    popClose:function(o){
        $(o).removeClass("on");
        setTimeout(function(){
            $(o).removeClass("ing");
        },500)
    }
}
