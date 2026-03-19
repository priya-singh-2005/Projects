window.addEventListener("load", function () {
    const loader = document.querySelector("#loader");

    setTimeout(() => {
        // loader.computedStyleMap.display = "none";
        loader.style.top = "-100%";

        var tl = gsap.timeline();
        tl.to("nav,nav div", {
            opacity: 1,
            x:2,
            delay:1,
            duration: 0.5,

        })
         tl.from("nav a", {
            opacity: 0,
            x:17,
            delay:0.5,
            duration: 0.6,
            stagger:0.2,
            

        })
        tl.to(".book", {
            opacity: 1,
            y: 10,
            duration: 0.5,
        });

    }, 7000);
})





var tl2 = gsap.timeline({
    scrollTrigger: {
        trigger: ".section1",
        scroller: "body",
        // markers:true,
        start: "top 40%",
        end: "top 0",


    }
})
tl2.from(".rooms,.card", {
    opacity: 0,
    x: -50,
    rotateY: 50,
    duration: 0.6,
    stagger: 0.4,

})
var tl3 = gsap.timeline({
    scrollTrigger: {
        trigger: ".section2",
        scroller: "body",
        // markers:true,
        start: "top 70%",
        end:"top 50%",
        scrub: 2,

    }
})
tl3.from(".fac ,.fac_card", {
    opacity: 0,
    x: -400,
    rotateY: 30,

    duration: 4,
    stagger: 0.3,
    ease: "power2.out",

})




var tl4 = gsap.timeline({
    scrollTrigger: {
        trigger: ".reach",
        scroller: "body",
        // markers:true,
        start: "top 30%",
        end: "top 0",



    }
})
tl4.from(".map", {
    opacity: 0,
    x: -100,
    duration: 0.1,
})
tl4.from(".content ", {
    opacity: 0,
    y: 100,
    duration: 0.4,
})

