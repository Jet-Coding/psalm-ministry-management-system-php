const joinNowButton = document.getElementById("joinButton");
let menu = document.querySelector(".nav-links");

function toggle() {
	menu.classList.toggle("open");
}

if (joinNowButton) {
	joinNowButton.addEventListener("click", () => {
		window.location.href = "log_in.html";
	});
}

// The JavaScript Loop & Slider Logic for Testimonial
// 1. Core Dataset
const testimonials = [
	{
		name: "Jason C. Gamalo",
		role: "National Training Director",
		image: "assets/images/Jason_Gamalo.jpg",
		quote:
			"Being part of PSALM has truly transformed my life. This ministry not only helped me grow in my faith but also equipped me to become a servant leader.",
	},
	{
		name: "Myra T. Yabut",
		role: "National Board Member",
		image: "assets/images/PSALM_Logo_Whith_Background.png",
		quote:
			"Serving with PSALM has been an incredible journey of faith and growth. I've seen lives transformed and leaders raised.",
	},
	{
		name: "Jun Marc Dapitan",
		role: "Digital Ministry Coordinator",
		image: "assets/images/Jun_Mark_Dapitan.jpg",
		quote:
			"PSALM has remained faithful to its mission of raising servant leaders who transform communities for Christ.",
	},
];

// 2. DOM Elements
const sliderWrapper = document.getElementById("testimonial-slider");
const paginationContainer = document.getElementById("pagination-container");

// 3. Loop and Render Elements
testimonials.forEach((item, index) => {
	// Render Testimonial Card (Note the added width and shrink-0 to stabilize flex layout)
	sliderWrapper.innerHTML += `
    <div class="testimonial-card w-full md:w-[calc(50%-10px)] lg:w-[calc(33.33%-14px)] shrink-0 bg-[#ddd] p-[40px_30px] rounded-[15px] shadow-lg flex flex-col justify-between hover:translate-y-[-5px] transition-transform">
      <div class="flex items-center mb-5">
        <img
          src="${item.image}"
          alt="${item.name}"
          class="w-[65px] h-[65px] rounded-full object-cover mr-4 border-4 border-[#018f48]" />
        <div class="profile-info">
          <p class="font-bold text-[1.1rem] text-[#004d26] m-0">${item.name}</p>
          <p class="text-[0.85rem] text-[#018f48] m-0 uppercase tracking-wide">${item.role}</p>
        </div>
      </div>
      <p class="italic text-[#1a202c] leading-relaxed m-0 relative">"${item.quote}"</p>
    </div>
  `;

	// Render Matching Pagination Dot
	paginationContainer.innerHTML += `
    <span 
      class="dot transition-all duration-300 h-3 bg-gray-400 rounded-full inline-block cursor-pointer ${index === 0 ? "bg-green-600 w-[30px] rounded-[20px]" : "w-3"}"
      data-index="${index}">
    </span>
  `;
});

// 4. Interactive Slider Control Engine
const dots = document.querySelectorAll(".dot");

dots.forEach((dot) => {
	dot.addEventListener("click", (e) => {
		const targetIndex = parseInt(e.target.getAttribute("data-index"));

		// Calculate translate shift percentage or pixels based on card width
		const firstCard = document.querySelector(".testimonial-card");
		const cardWidthWithGap = firstCard.offsetWidth + 20; // 20px is equal to your gap-5 width

		// Move Slider Container
		sliderWrapper.style.transform = `translateX(-${targetIndex * cardWidthWithGap}px)`;

		// Update Active UI States for Dots
		dots.forEach((d, idx) => {
			if (idx === targetIndex) {
				d.className =
					"dot transition-all duration-300 h-3 bg-green-600 w-[30px] rounded-[20px] inline-block cursor-pointer";
			} else {
				d.className =
					"dot transition-all duration-300 h-3 w-3 bg-gray-400 rounded-full inline-block cursor-pointer";
			}
		});
	});
});

// Document Modal for Programs
document.addEventListener("DOMContentLoaded", () => {
	const modal = document.getElementById("programModal");
	const modalImg = document.getElementById("modal-img");
	const modalTitle = document.getElementById("modal-title");
	const modalDesc = document.getElementById("modal-desc");
	const closeBtn = document.querySelector(".close-btn");

	document.querySelectorAll(".program").forEach((program) => {
		const img = program.querySelector(".project-image");

		img.onclick = () => {
			modal.style.display = "flex";

			modalImg.src = img.src;
			modalTitle.innerText = program.querySelector("h3").innerText;
			modalDesc.innerText = program.querySelector("p").innerText;

			document.body.style.overflow = "hidden";
		};
	});

	const closeModal = () => {
		modal.style.display = "none";
		document.body.style.overflow = "auto";
	};

	closeBtn.onclick = closeModal;
	window.onclick = (e) => {
		if (e.target === modal) closeModal();
	};
});

document.getElementById("readMoreBtn").addEventListener("click", function () {
	const moreText = document.querySelector(".more-text");
	const btnText = document.getElementById("readMoreBtn");

	if (moreText.style.display === "none") {
		moreText.style.display = "inline"; // Or "block" depending on your layout
		btnText.innerHTML = "READ LESS";
	} else {
		moreText.style.display = "none";
		btnText.innerHTML = "READ MORE";
	}
});
