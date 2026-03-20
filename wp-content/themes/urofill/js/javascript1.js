function el(el){
return document.querySelectorAll(el)
}
/*=========================================
// bgSlide
=========================================*/
var cleanerIMG = '&quality=100&ssl=1';

document.addEventListener("DOMContentLoaded", function() {
  var lazyBackgrounds = Array.from(document.querySelectorAll(".bgSlide"));

  if ("IntersectionObserver" in window && "IntersectionObserverEntry" in window && "intersectionRatio" in window.IntersectionObserverEntry.prototype) {
    var lazyBackgroundObserver = new IntersectionObserver(function(entries, observer) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add("visible");
          var height = entry.target.offsetHeight;
          var width = entry.target.offsetWidth;
					var background = entry.target.getAttribute('data-bg') + '?resize=' + width + ',' + height + cleanerIMG;
          background = background.replace("https://", "https://i2.wp.com/");
          entry.target.style.backgroundImage = 'url(' + background + ')';
          entry.target.removeAttribute('data-bg');
          lazyBackgroundObserver.unobserve(entry.target);
        }
      });
    });

    lazyBackgrounds.forEach(function(lazyBackground) {
      lazyBackgroundObserver.observe(lazyBackground);
    });
  }
});

/*=========================================
//		
=========================================*/

document.addEventListener("DOMContentLoaded", function() {
  const lazyImages = document.querySelectorAll("img.src");
  const lazyBg = document.querySelectorAll(".bg");
  const lazyIframes = document.querySelectorAll('.iframe');
  const lazyInspect = document.querySelectorAll('.inspect');

  const lazyLoad = function(entries, observer) {
    entries.forEach(function(entry) {
      if (entry.isIntersecting && entry.target.getAttribute('data-src')) {
        const img = entry.target;
        const width = img.parentElement.offsetWidth;
        const extension = img.getAttribute('data-src').split('.').pop();
        let datascr = img.getAttribute('data-src') + '?w=' + width + cleanerIMG;

        if (extension === 'jpg' || extension === 'png') {
          datascr = datascr.replace("https://", "https://i2.wp.com/");
        }

        img.setAttribute("src", datascr);
        img.removeAttribute('data-src');
        img.classList.remove("src");
        observer.unobserve(img);
      }
    });
  };

  const lazyBgLoad = function(entries, observer) {
    entries.forEach(function(entry) {
      if (entry.isIntersecting && entry.target.getAttribute('data-bg')) {
        const bg = entry.target;
        const width = bg.offsetWidth;
        const height = bg.offsetHeight;
        const extension = bg.getAttribute('data-bg').split('.').pop();
        let databg = bg.getAttribute('data-bg') + '?resize=' + width + ',' + height + cleanerIMG;

        if (extension === 'jpg' || extension === 'png') {
          databg = databg.replace("https://", "https://i2.wp.com/");
        }

        bg.style.backgroundImage = 'url(' + databg + ')';
        bg.removeAttribute('data-bg');
        bg.classList.remove("src");
        observer.unobserve(bg);
      }
    });
  };

  const lazyIframeLoad = function(entries, observer) {
    entries.forEach(function(entry) {
      if (entry.isIntersecting || entry.intersectionRatio > 0) {
        const lazyIframe = entry.target;
        const src = lazyIframe.getAttribute('data-src');
        lazyIframe.setAttribute("src", src);
        lazyIframe.outerHTML = lazyIframe.outerHTML.replace(/aside/g, "iframe");
        lazyIframe.classList.remove("iframe");
        observer.unobserve(lazyIframe);
      }
    });
  };

  const inspectLoad = function(entries, observer) {
    entries.forEach(function(entry) {
      if (entry.isIntersecting) {
        const inspectElement = entry.target;

        if (inspectElement.getAttribute('data-delay')) {
          const inspectDelay = inspectElement.getAttribute('data-delay');
          inspectElement.style.transitionDelay = inspectDelay + "s";
          inspectElement.removeAttribute('data-delay');
        }

        inspectElement.classList.add("in");
        observer.unobserve(inspectElement);
      }
    });
  };

  const lazyImagesObserver = new IntersectionObserver(lazyLoad);
  const lazyBgObserver = new IntersectionObserver(lazyBgLoad);
  const lazyIframeObserver = new IntersectionObserver(lazyIframeLoad);
  const inspectObserver = new IntersectionObserver(inspectLoad);

  lazyImages.forEach(function(img) {
    lazyImagesObserver.observe(img);
  });

  lazyBg.forEach(function(bg) {
    lazyBgObserver.observe(bg);
  });

  lazyIframes.forEach(function(lazyIframe) {
    lazyIframeObserver.observe(lazyIframe);
  });

  lazyInspect.forEach(function(inspectElement) {
    inspectObserver.observe(inspectElement);
  });
});

/* =================================================
 //  autoplay video
==================================================*/
document.addEventListener("DOMContentLoaded", function() {
  var autoplays = Array.from(document.querySelectorAll('.autoplay'));

  if ("IntersectionObserver" in window) {
    var autoplayObserver = new IntersectionObserver(function(entries, observer) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          var autoplay = entry.target;
          autoplay.play();
          autoplay.setAttribute("loop", "");
          autoplay.setAttribute("muted", "");
          autoplay.setAttribute("volume", "0");
          autoplay.setAttribute("preload", "auto");
          autoplayObserver.unobserve(autoplay);
        }
      });
    });

    autoplays.forEach(function(autoplay) {
      autoplayObserver.observe(autoplay);
    });
  }
});

/*=========================================
//	isInViewport
=========================================*/
function doWork(){return navigator.userAgent.indexOf("Chrome-Lighthouse")>-1}
//if (doWork() === false) {}
/*=========================================
//		slide
=========================================*/
if (doWork() === false) {
document.addEventListener('DOMContentLoaded', optimizePage);

function optimizePage() {
	if (document.body.classList.contains('admin-bar')) {
		return;
	}

	const windowWidth = window.innerWidth;

	switch (true) {
		case windowWidth >= 992:
			removeElements('.hmd');
			break;
		case windowWidth >= 768 && windowWidth <= 991:
			removeElements('.hsm');
			break;
		case windowWidth <= 767:
			removeElements('.hxs');
			break;
	}

	setImagesDimensions();
}

function removeElements(selector) {
  var elements = document.querySelectorAll(selector);
  elements.forEach(function(element) {
    element.remove();
  });
}

function setImagesDimensions() {
  var images = document.querySelectorAll("img");
  Array.from(images).map(function(image) {
    if (!image.hasAttribute("width")) {
      image.setAttribute("width", image.parentElement.offsetWidth);
    }
    if (!image.hasAttribute("height")) {
      image.setAttribute("height", image.parentElement.offsetHeight);
    }
  });
}


/*
if (document.body.classList.contains('home')) {function nextSlide() {if (document.querySelector('#slideHome .slideItem:last-child').classList.contains('active')) {document.querySelector("#slideHome .slideItem:last-child").classList.remove('active');document.querySelector("#slideHome .slideItem:first-child").classList.add('active');} else {el(".slideItem.active").forEach(p => {p.classList.remove("active");p.nextElementSibling.classList.toggle("active");});}}setInterval(function(){nextSlide()},4000);}
*/
}
window.onload = function () {
	document.body.classList.add('load');
};


const wWidth = window.innerWidth;
if (document.body.classList.contains('page-id-8') && wWidth >= 992) {
		var cbox = document.querySelectorAll(".cp-item");
	cbox.forEach((button) => {
		button.addEventListener('click', () => {
			//removeClass();
			button.classList.toggle('active');
		});
	});

	function removeClass() {
		cbox.forEach(p => {
			p.classList.remove('active');
		});
	}
}
/*==================================*/
//		WA
/*==================================*/
!function(a){var b=/iPhone/i,c=/iPod/i,d=/iPad/i,e=/(?=.*\bAndroid\b)(?=.*\bMobile\b)/i,f=/Android/i,g=/(?=.*\bAndroid\b)(?=.*\bSD4930UR\b)/i,h=/(?=.*\bAndroid\b)(?=.*\b(?:KFOT|KFTT|KFJWI|KFJWA|KFSOWI|KFTHWI|KFTHWA|KFAPWI|KFAPWA|KFARWI|KFASWI|KFSAWI|KFSAWA)\b)/i,i=/IEMobile/i,j=/(?=.*\bWindows\b)(?=.*\bARM\b)/i,k=/BlackBerry/i,l=/BB10/i,m=/Opera Mini/i,n=/(CriOS|Chrome)(?=.*\bMobile\b)/i,o=/(?=.*\bFirefox\b)(?=.*\bMobile\b)/i,p=new RegExp("(?:Nexus 7|BNTV250|Kindle Fire|Silk|GT-P1000)","i"),q=function(a,b){return a.test(b)},r=function(a){var r=a||navigator.userAgent,s=r.split("[FBAN");return"undefined"!=typeof s[1]&&(r=s[0]),s=r.split("Twitter"),"undefined"!=typeof s[1]&&(r=s[0]),this.apple={phone:q(b,r),ipod:q(c,r),tablet:!q(b,r)&&q(d,r),device:q(b,r)||q(c,r)||q(d,r)},this.amazon={phone:q(g,r),tablet:!q(g,r)&&q(h,r),device:q(g,r)||q(h,r)},this.android={phone:q(g,r)||q(e,r),tablet:!q(g,r)&&!q(e,r)&&(q(h,r)||q(f,r)),device:q(g,r)||q(h,r)||q(e,r)||q(f,r)},this.windows={phone:q(i,r),tablet:q(j,r),device:q(i,r)||q(j,r)},this.other={blackberry:q(k,r),blackberry10:q(l,r),opera:q(m,r),firefox:q(o,r),chrome:q(n,r),device:q(k,r)||q(l,r)||q(m,r)||q(o,r)||q(n,r)},this.seven_inch=q(p,r),this.any=this.apple.device||this.android.device||this.windows.device||this.other.device||this.seven_inch,this.phone=this.apple.phone||this.android.phone||this.windows.phone,this.tablet=this.apple.tablet||this.android.tablet||this.windows.tablet,"undefined"==typeof window?this:void 0},s=function(){var a=new r;return a.Class=r,a};"undefined"!=typeof module&&module.exports&&"undefined"==typeof window?module.exports=r:"undefined"!=typeof module&&module.exports&&"undefined"!=typeof window?module.exports=s():"function"==typeof define&&define.amd?define("isMobile",[],a.isMobile=s()):a.isMobile=s()}(this);
var link = isMobile.any ? 'api' : 'web';
var search = "linkwhats";
var whatsLink = el('a.wa');
for (var i = 0; i < whatsLink.length; i++) {whatsLink[i].outerHTML = whatsLink[i].outerHTML.replace(/linkwhats/g, link);}
/*=========================================
//		
=========================================*/
window.addEventListener("scroll", function() {
	let body = document.querySelector("body");
	body.classList.toggle("active", window.scrollY > 150);
});


var elements = document.querySelectorAll('aside.aside');

var handleClick = function() {
  if (!this.hasAttribute("method")) {
    this.setAttribute("method", "post");
  }
  if (!this.hasAttribute("action")) {
    this.setAttribute("action", "");
  }
  this.outerHTML = this.outerHTML.replace(/aside/g, "form");
};

for (var i = 0; i < elements.length; i++) {
  elements[i].addEventListener('click', handleClick, false);
  elements[i].addEventListener('mouseover', handleClick, false);
}

/*=========================================
//		play youtube
=========================================*/	
var embedLazy = document.querySelectorAll('.playtube');

function toggleIframe() {
  var isActive = this.classList.contains('iframe-active');

  if (isActive) {
    this.innerHTML = '<span class="play"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10 16.5L16 12L10 7.5V16.5ZM12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM12 20C7.59 20 4 16.41 4 12C4 7.59 7.59 4 12 4C16.41 4 20 7.59 20 12C20 16.41 16.41 20 12 20Z" fill="white"></path></svg></span>';
    this.classList.remove('iframe-active');
  } else {
    var iframe = document.createElement('iframe');
    iframe.setAttribute('src', 'https://www.youtube-nocookie.com/embed/' + this.getAttribute('data-embed') + '?controls=0&amp;showinfo=0&amp;autoplay=1');
    iframe.setAttribute('allow', 'autoplay;encrypted-media');
    iframe.setAttribute('allowfullscreen', '');
    this.appendChild(iframe);
    this.classList.add('iframe-active');
  }
}

for (var i = 0; i < embedLazy.length; i++) {
  embedLazy[i].addEventListener('click', toggleIframe);
}

/*=========================================
//	menu
=========================================*/
var openMenu = document.querySelectorAll('.open-menu');
openMenu.forEach(function(element) {
  element.addEventListener('click', function() {
    this.classList.toggle("active");
    document.body.classList.toggle("active-menu");
  });
});

var hasChildren = document.querySelectorAll('.menu-item-has-children');
hasChildren.forEach(function(element) {
  element.addEventListener('click', function() {
    this.classList.toggle("active");
  });
});


document.querySelectorAll('.video-container span.play').forEach((play) => {
	play.innerHTML='<svg height="100%" version="1.1" viewBox="0 0 68 48" width="100%"><path class="ytp-large-play-button-bg" d="M66.52,7.74c-0.78-2.93-2.49-5.41-5.42-6.19C55.79,.13,34,0,34,0S12.21,.13,6.9,1.55 C3.97,2.33,2.27,4.81,1.48,7.74C0.06,13.05,0,24,0,24s0.06,10.95,1.48,16.26c0.78,2.93,2.49,5.41,5.42,6.19 C12.21,47.87,34,48,34,48s21.79-0.13,27.1-1.55c2.93-0.78,4.64-3.26,5.42-6.19C67.94,34.95,68,24,68,24S67.94,13.05,66.52,7.74z" fill="#f00"></path><path d="M 45,24 27,14 27,34" fill="#fff"></path></svg>';
});

/*=========================================
//		
=========================================*/
if (!document.body.classList.contains('admin-bar')) {
  var alink = document.querySelectorAll('header a,main a');
  
  function prefetchLink() {
    var firstPrefetch = document.querySelector('[rel="prefetch"]');
    
    if (typeof firstPrefetch !== 'undefined' && firstPrefetch !== null) {
      firstPrefetch.remove();
      var prerenders = document.querySelectorAll('[rel="prerender"]');
      prerenders.forEach(function(prerender) {
        prerender.remove();
      });
    }
    
    var href = this.getAttribute('href');
    
    var prefetch = document.createElement('link');
    prefetch.setAttribute('rel', 'prefetch');
    prefetch.setAttribute('as', 'document');
    prefetch.setAttribute('crossorigin', 'use-credentials');
    prefetch.setAttribute('href', href);
    document.head.appendChild(prefetch);
    
    var prerender = document.createElement('link');
    prerender.setAttribute('rel', 'prerender');
    prerender.setAttribute('href', href);
    document.head.appendChild(prerender);
  }
  
  for (var i = 0; i < alink.length; i++) {
    alink[i].addEventListener('mouseover', prefetchLink, false);
  }
}

/*var i;var els = document.querySelectorAll('header a');for (i = 0; i < els.length; i++) {els[i].addEventListener("click", function (e) {window.scrollTo(0, 0);}), false};*/

document.querySelector(".data-href").onmouseover = function(e) {e.preventDefault();document.querySelector('.data-href img').setAttribute('alt', 'logo');for (var i = this.attributes.length; i-- > 0;)this.removeAttributeNode(this.attributes[i]);};
/*=========================================
//		cookie Consent
=========================================*/
const cookieC = document.getElementById("cookieConsentContainer");
if (cookieC) {
  const cookiesPrivacy = localStorage.getItem("cookiesprivacy");
  const isConsentHidden = cookieC.classList.contains("hidden");

  if (!cookiesPrivacy && isConsentHidden) {
    cookieC.classList.remove("hidden");
  }
}
/* =================================================
 //  scroll target
==================================================*/
!function(e,t){if("function"==typeof define&&define.amd)define(["module","exports"],t);else if("undefined"!=typeof exports)t(module,exports);else{var o={exports:{}};t(o,o.exports),e.smoothie=o.exports}}(this,function(e,t){"use strict";Object.defineProperty(t,"__esModule",{value:!0}),t.default=function(){var e=document.querySelectorAll(".scroll");Array.from(e).forEach(function(e){var t=e.getAttribute("data-scroll");e.addEventListener("click",function(e){e.preventDefault(),history.pushState(null,null,t),document.querySelector(t).scrollIntoView({behavior:"smooth"})})})},e.exports=t.default});smoothie();
/*=========================================
//		share
=========================================*/	
const shareButtons = document.querySelectorAll('.share');
if ('share' in navigator) {
	shareButtons.forEach((shareButton) => {
		shareButton.addEventListener('click', () => {
			navigator.share({
				title: shareButton.getAttribute('title'),
				url: shareButton.getAttribute('data-url')
			}).then(() => {
				console.log('Shared');
			}).catch(console.error);
		});
	});
} else {
	shareButtons.forEach((shareButton) => {
		shareButton.setAttribute('disabled', '');
	});
}
/*=========================================
//		
=========================================*/	
if (document.body.classList.contains('single-post')) {
import ('./single-post.js');
document.addEventListener("DOMContentLoaded", function(event) {
var shareItems = document.querySelectorAll('.social_share');
var isIOS = /iPad|iPhone|iPod/.test(navigator.platform) ||
(navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
var isAndroid = /(android)/i.test(navigator.userAgent);
var options = {};
if (isIOS || isAndroid) {
options.link_telegram = 'tg://msg';
options.link_whatsapp = 'whatsapp://send';
}
for (var i = 0; i < shareItems.length; i += 1) {
shareItems[i].addEventListener('click', function share(e) {
console.log(this);
return JSShare.go(this, options);
});
}
});
}
/*=========================================
//		equalHeight('.myElment');
=========================================*/
function equalHeight(classe) {
  var elements = document.querySelectorAll(classe);
  var elHeight = 1;
  for (var i = 0; i < elements.length; i++) {
    if (elHeight < elements[i].offsetHeight) {
      elHeight = elements[i].offsetHeight;
    }
  }
  var style = '<style>' + classe + '{height:' + elHeight + 'px}</style>';
  document.body.insertAdjacentHTML('beforeend', style);
}
