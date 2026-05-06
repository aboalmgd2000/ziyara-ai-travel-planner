/* ======= GLOBAL VARIABLES ======= */
let currentPlan = null; // المتغير العالمي لحفظ بيانات الرحلة

/* ======= MODE SWITCH (AI vs Packages) ======= */
function switchMode(mode) {
    document.getElementById('btn-packages').classList.toggle('active', mode === 'packages');
    document.getElementById('btn-ai').classList.toggle('active', mode === 'ai');
    document.getElementById('sec-packages').classList.toggle('hidden', mode !== 'packages');
    document.getElementById('sec-ai').classList.toggle('hidden', mode !== 'ai');
    
    window.scrollTo({
        top: document.querySelector('.trips-hero').offsetHeight + 60,
        behavior: 'smooth'
    });
}

/* ======= BUDGET SLIDER ======= */
function updateBudget(val) {
    document.getElementById('budgetDisplay').textContent = '$' + Number(val).toLocaleString();
    const slider = document.getElementById('budgetSlider');
    const min = slider.min || 200;
    const max = slider.max || 3000;
    const pct = ((val - min) / (max - min)) * 100;
    slider.style.background = `linear-gradient(90deg, var(--primary) ${pct}%, #E8E8E8 ${pct}%)`;
}
// تشغيل مبدئي
updateBudget(700);

/* ======= SELECTION HANDLERS ======= */
function selectDay(btn) {
    document.querySelectorAll('.day-opt').forEach(b => b.classList.remove('selected'));
    btn.classList.add('selected');
}

function toggleInterest(btn) {
    btn.classList.toggle('selected');
}

function selectTraveler(btn) {
    document.querySelectorAll('.traveler-opt').forEach(b => b.classList.remove('selected'));
    btn.classList.add('selected');
}

/* ======= FILTER PACKAGES ======= */
function filterTrips(btn, cat) {
    document.querySelectorAll('.fpill').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.trip-card').forEach(c => {
        c.style.display = (cat === 'all' || c.dataset.cat === cat) ? '' : 'none';
    });
}

/* ======= GENERATE TRIP (API CALL) ======= */
function generateTrip() {
    const days = document.querySelector('.day-opt.selected')?.textContent.trim() || '7 Days';
    const budget = document.getElementById('budgetSlider').value;
    const interests = [...document.querySelectorAll('.interest-opt.selected')].map(b => b.textContent.trim()).join(', ');
    const traveler = document.querySelector('.traveler-opt.selected')?.textContent.trim() || 'Solo';

    const resultPlaceholder = document.getElementById('resultPlaceholder');
    const aiLoading = document.getElementById('aiLoading');
    
    // إخفاء الواجهة القديمة
    if (resultPlaceholder) resultPlaceholder.style.display = 'none';
    document.getElementById('resultHeader').classList.remove('show');
    document.getElementById('resultBody').classList.remove('show');
    document.getElementById('resultCta').classList.remove('show');
    if (aiLoading) aiLoading.classList.add('show');

    fetch("/ai-generate", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ days, budget, interest: interests, persons: traveler })
    })
    .then(response => {
        if (!response.ok) throw new Error('Network response was not ok');
        return response.json();
    })
    .then(plan => {
        currentPlan = plan; // حفظ الخطة عالمياً
        renderResult(plan, days, budget, traveler);
    })
    .catch(error => {
        if (aiLoading) aiLoading.classList.remove('show');
        if (resultPlaceholder) resultPlaceholder.style.display = 'block';
        console.error('Error:', error);
        alert('AI connection error. Please try again.');
    });
}

/* ======= RENDER RESULT ======= */
function renderResult(plan, days, budget, traveler) {
    // 1. إخفاء اللودينج
    document.getElementById('aiLoading').classList.remove('show');

    // 2. تحديث الجزء العلوي (العنوان + الصورة)
    // لاحظ إننا سحبنا plan.city_image اللي ضفناه في الكنترولر
    const header = document.getElementById('resultHeader');
    header.innerHTML = `
        <div class="result-image-wrapper" style="width: 100%; height: 250px; border-radius: 15px; overflow: hidden; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            <img src="${plan.city_image}" style="width: 100%; height: 100%; object-fit: cover;" alt="${plan.main_destination}">
        </div>
        <h2 id="resultTitle" style="font-family: 'Volkhov', serif; color: #085041; margin-bottom: 10px;">${plan.title}</h2>
        <p id="resultSubtitle" style="color: #64748b; font-size: 1rem; margin-bottom: 20px;">${plan.description}</p>
        
        <div id="resultMeta" class="result-meta" style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 20px;">
            <div class="result-meta-item" style="background: #f1f5f9; padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; color: #475569;">📅 ${days}</div>
            <div class="result-meta-item" style="background: #f1f5f9; padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; color: #475569;">💰 $${plan.total_price || budget}</div>
            <div class="result-meta-item" style="background: #f1f5f9; padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; color: #475569;">👤 ${traveler}</div>
        </div>
    `;
    header.classList.add('show');

    // 3. رسم الأيام (Itinerary)
    const body = document.getElementById('resultBody');
    if (plan.itinerary && Array.isArray(plan.itinerary)) {
        body.innerHTML = plan.itinerary.map((item, i) => `
            <div class="day-plan ${i === 0 ? 'open' : ''}" onclick="this.classList.toggle('open')" 
                 style="margin-bottom: 12px; border: 1px solid #eef2f6; border-radius: 12px; background: #fff; cursor: pointer; transition: 0.3s;">
                <div style="padding: 15px; display: flex; justify-content: space-between; align-items: center; background: #f8fafc; border-radius: 12px 12px 0 0;">
                    <i class="fas fa-chevron-down" style="color: #64748b; font-size: 0.8rem;"></i>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <strong style="color: #1e293b;">Day ${item.day}</strong>
                        <span style="background: #085041; color: #fff; width: 26px; height: 26px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; font-weight: bold;">${item.day}</span>
                    </div>
                </div>
                <div class="day-content" style="padding: 18px; color: #475569; direction: ltr; text-align: left; line-height: 1.6;">
                    ${item.activity}
                </div>
            </div>
        `).join('');
    }

    body.classList.add('show');
    document.getElementById('resultCta').classList.add('show');
}

/* ======= REDIRECT TO CHECKOUT ======= */
function goToCheckout() {
    if (!currentPlan) {
        alert("Please generate a trip first!");
        return;
    }
    
    const tripTitle = currentPlan.title || "Custom AI Trip";
    const mainDest = currentPlan.main_destination || "";

    // التحويل لصفحة الـ Checkout مع البيانات
    const url = `/ai-checkout?trip=${encodeURIComponent(tripTitle)}&dest=${encodeURIComponent(mainDest)}`;
    window.location.href = url;
}

/* ======= MODALS (For Standard Packages) ======= */
function openBookModal(name, duration, price) {
    document.getElementById('modalTripName').textContent = name;
    document.getElementById('modalTripMeta').textContent = `${duration} · ${price} per person`;
    document.getElementById('bookModal').style.display = 'flex';
}

function closeBookModal() {
    document.getElementById('bookModal').style.display = 'none';
}

function confirmBooking() { 
    closeBookModal();
    document.getElementById('successModal').style.display = 'flex';
}

/* ======= UTILS & REVEAL ======= */
const ro = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            ro.unobserve(entry.target);
        }
    });
}, { threshold: 0.1 });
document.querySelectorAll('.reveal').forEach(el => ro.observe(el));


// ده كوبري عشان لو الـ HTML بينادي بالاسم القديم
window.openAIPlanModal = goToCheckout;