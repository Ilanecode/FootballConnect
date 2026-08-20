import { gsap } from "gsap";


const tl = gsap.timeline({
    repeat: -1,
    yoyo: true
});

tl.to("#player", {

    y: -5,

    x: 2,

    rotation: 0.8,

    scale: 1.02,

    duration: 3,

    ease: "sine.inOut"

});

// Respiration
gsap.to("#player", {
    y: -6,
    duration: 2.5,
    repeat: -1,
    yoyo: true,
    ease: "sine.inOut"
});

// Zoom
gsap.to("#player", {
    scale: 1.01,
    duration: 2.5,
    repeat: -1,
    yoyo: true,
    ease: "sine.inOut"
});

// Léger balancement
gsap.to("#player", {
    rotation: 0.7,
    duration: 4,
    repeat: -1,
    yoyo: true,
    ease: "sine.inOut"
});

// Flottement horizontal
gsap.to("#player", {
    x: 3,
    duration: 3,
    repeat: -1,
    yoyo: true,
    ease: "sine.inOut"
});

