@extends('layouts.frontend')

@section('title', 'Royal Egypt — ' . ($days['title'] ?? 'Your Itinerary'))

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/itinerary.css') }}">
<style>
    /* تظبيط الناف بار والفوتر ليتناسبوا مع تصميمك الملكي */
    header {
        position: absolute; width: 100%; z-index: 1000;
        background: rgba(22, 16, 10, 0.1) !important;
        backdrop-filter: blur(8px);
    }
    footer {
        background: #16100A !important; color: #F5EDD8 !important;
        position: relative; z-index: 2;
    }
    body { cursor: none; } /* للحفاظ على الماوس الذهبي بتاعك */
</style>
@endsection

@section('content')
<div id="cur"></div>
<div id="cur2"></div>

<canvas id="particles"></canvas>

<div id="loader">
    <div class="loader-title">Royal <em>Egypt</em></div>
    <div class="loader-bar"><div class="loader-fill"></div></div>
</div>

<section class="hero" id="hero">
    <div class="hero-arch-bg"></div>
    <div class="hero-glyphs" id="glyphs"></div>

    <div class="hero-content">
        <div class="hero-eyebrow">
            <div class="eyebrow-gem"></div>
            AI-Generated Itinerary
            <div class="eyebrow-gem"></div>
        </div>
        <h1 class="hero-title">
    {{ $plan['title'] ?? 'Royal Nile Expedition' }}
    <em>{{ count($days['itinerary'] ?? []) }} Days</em>
</h1>
<div class="hero-badges">
    <span class="h-badge"><i class="fas fa-calendar"></i> {{ $startDate ?? 'TBA' }}</span>
    <span class="h-badge"><i class="fas fa-map-marker-alt"></i> {{ $plan['main_destination'] ?? 'Egypt' }}</span>
    <span class="h-badge"><i class="fas fa-dollar-sign"></i> ~${{ number_format($plan['total_price'] ?? 0) }}</span>
</div>
    </div>

    <div class="hero-scroll-hint" onclick="document.getElementById('content').scrollIntoView({behavior:'smooth'})">
        Explore Journey
        <div class="scroll-arrow"></div>
    </div>
</section>

<div class="stats-strip">
    <div class="stat-item"><div class="stat-num" data-target="{{ count($days['itinerary'] ?? []) }}">0</div><div class="stat-lbl">Days</div></div>
    <div class="stat-item"><div class="stat-num" data-target="28">0</div><div class="stat-lbl">Activities</div></div>
    <div class="stat-item"><div class="stat-num" data-target="6">0</div><div class="stat-lbl">Cities</div></div>
    <div class="stat-item"><div class="stat-num" data-target="{{ $days['total_price'] ?? 3200 }}">0</div><div class="stat-lbl">Est. Cost $</div></div>
</div>

<div class="main" id="content">
    <div class="section-head">
        <div class="section-divider"><div class="sdiv-line"></div><div class="sdiv-gem"></div><div class="sdiv-line" style="background:linear-gradient(90deg,var(--gold),transparent)"></div></div>
        <h2>Your Complete Itinerary</h2>
        <p>Click any day to explore the full schedule</p>
    </div>

    <div class="highlights">
        @php $highlightsArray = $days['highlights'] ?? ['Pyramids', 'Nile Cruise', 'Valley of Kings']; @endphp
        @foreach($highlightsArray as $hl)
            <span class="hl-tag">{{ $hl }}</span>
        @endforeach
    </div>

    <div class="days-grid" id="days-grid">
    @php 
        // بما إننا بعتنا الـ fullPlan في متغير اسمه $days من الكنترولر
        // فالكود ده هيقرأ الـ itinerary صح ويطلع الكروت
        $itinerary = $days['itinerary'] ?? [];
    @endphp

    @if(!empty($itinerary))
        @foreach($itinerary as $index => $day)
            @php $currentNum = (int)$index + 1; @endphp
            
            <div class="day-card" data-day="{{ $currentNum }}" onclick="openPopup({{ $currentNum }})">
                <div class="card-top">
                    <div class="card-num">
                        <div class="cn-day">Day</div>
                        <div class="cn-num">{{ str_pad($currentNum, 2, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <div class="card-meta">
                        <div class="card-title">{{ $day['title'] ?? 'Egypt Adventure' }}</div>
                        <div class="card-date-loc">
                            <span class="card-date">
                                <i class="fas fa-calendar" style="color:#B8861A;margin-right:5px"></i>
                                {{ $day['date'] ?? '' }}
                            </span>
                            <span class="card-loc">
                                <i class="fas fa-location-dot"></i>
                                {{ $day['destination'] ?? 'Egypt' }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-acts-preview">
                    @if(isset($day['activities']) && is_array($day['activities']))
                        @foreach(array_slice($day['activities'], 0, 4) as $act)
                            <span class="act-pill">
                                <span class="act-pill-dot dot-{{ $act['type'] ?? 'monument' }}"></span>
                                {{ $act['activity'] ?? ($act['name'] ?? '') }}
                            </span>
                        @endforeach
                    @endif
                    <span class="card-open-hint">View Day <i class="fas fa-arrow-right"></i></span>
                </div>
            </div>
        @endforeach
    @endif
</div>

    <div class="cta-section">
        <h2>Ready to <em>Begin</em> Your Journey?</h2>
        <p>Customize dates, upgrade hotels, or add exclusive experiences</p>
        <div class="cta-btns">
            <button class="btn-secondary" onclick="window.print()"><i class="fas fa-print"></i> Print Itinerary</button>
            
            {{-- التعديل هنا: استخدام اسم الروت الصحيح trip.customize --}}
            <a href="{{ route('trip.customize', [
                'trip' => $days['title'] ?? 'Royal Trip',
                'dest' => $days['main_destination'] ?? 'Egypt',
                'base_price' => $days['total_price'] ?? 3200,
                'days' => count($itinerary)
            ]) }}" class="btn-primary" style="text-decoration: none; display: inline-flex; align-items: center; justify-content: center;">
                <i class="fas fa-sliders-h" style="margin-right: 8px;"></i> CUSTOMIZE & BOOK
            </a>
        </div>
    </div>
</div>

<div id="overlay" onclick="handleOverlayClick(event)">
    <div class="popup" id="popup">
        <div class="popup-header">
            <button class="popup-close" onclick="closePopup()"><i class="fas fa-times"></i></button>
            <div class="ph-eyebrow" id="ph-eyebrow"></div>
            <div class="ph-title" id="ph-title"></div>
            <div class="ph-meta" id="ph-meta"></div>
        </div>
        <div class="popup-body" id="popup-body"></div>
        <div class="popup-footer">
            <div class="pf-count" id="pf-count"></div>
            
            {{-- التعديل هنا برضه عشان الزرار اللي في الـ Popup يشتغل --}}
            <a href="{{ route('trip.customize', [
                'trip' => $days['title'] ?? 'Royal Trip',
                'dest' => $days['main_destination'] ?? 'Egypt',
                'base_price' => $days['total_price'] ?? 3200,
                'days' => count($itinerary)
            ]) }}" class="btn-book" style="text-decoration: none;">
                <i class="fas fa-sliders-h"></i> Customize This Day
            </a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// ══ DATA ══
const rawPlan = @json($days);
const DAYS = (rawPlan && rawPlan.itinerary) ? rawPlan.itinerary : [];

const TYPE_LBL={transport:"Transport",monument:"Monument",nature:"Nature",culture:"Culture",adventure:"Adventure",food:"Food & Dining",night:"Night Event"};

// ══ CURSOR ══
const cur=document.getElementById('cur'),cur2=document.getElementById('cur2');
document.addEventListener('mousemove',e=>{
  cur.style.left=e.clientX+'px';cur.style.top=e.clientY+'px';
  setTimeout(()=>{cur2.style.left=e.clientX+'px';cur2.style.top=e.clientY+'px'},60);
});

// Particles
const canvas=document.getElementById('particles');
const ctx=canvas.getContext('2d');
let W,H,particles=[];
function resizeCanvas(){W=canvas.width=window.innerWidth;H=canvas.height=window.innerHeight}
resizeCanvas();window.addEventListener('resize',resizeCanvas);
function makeParticle(){return{x:Math.random()*W,y:Math.random()*H,r:.6+Math.random()*1.6,vx:(Math.random()-.5)*.25,vy:-.15-Math.random()*.3,a:Math.random()*Math.PI*2,life:1}}
for(let i=0;i<60;i++) particles.push(makeParticle());
function drawParticles(){
  ctx.clearRect(0,0,W,H);
  particles.forEach((p,i)=>{
    p.x+=p.vx;p.y+=p.vy;p.life-=.003;
    if(p.life<=0||p.y<-10) particles[i]=makeParticle();
    ctx.save();ctx.globalAlpha=p.life*.5;
    ctx.fillStyle='rgba(184,134,26,0.7)';
    ctx.beginPath();ctx.arc(p.x,p.y,p.r,0,Math.PI*2);ctx.fill();ctx.restore();
  });
  requestAnimationFrame(drawParticles);
}
drawParticles();

window.addEventListener('load',()=>{
  setTimeout(()=>{document.getElementById('loader').classList.add('hide');
    countUpNumbers();revealCards();},1900);
});

function countUpNumbers(){
  document.querySelectorAll('.stat-num').forEach(el=>{
    const target=parseInt(el.dataset.target);
    const dur=target>1000?1800:900;
    const step=dur/60;
    let curr=0;
    const inc=target/60;
    const t=setInterval(()=>{
      curr=Math.min(curr+inc,target);
      el.textContent=target>999?'$'+Math.round(curr).toLocaleString():Math.round(curr);
      if(curr>=target)clearInterval(t);
    },step);
  });
}

function revealCards(){
  const observer=new IntersectionObserver(entries=>{
    entries.forEach(e=>{
      if(e.isIntersecting){
        setTimeout(()=>e.target.classList.add('visible'),50);
        observer.unobserve(e.target);
      }
    });
  },{threshold:.12});
  document.querySelectorAll('.day-card').forEach((el,i)=>{
    el.style.transitionDelay=(i*.07)+'s';
    observer.observe(el);
  });
}

function openPopup(n){
  const d = DAYS[n-1];
  if(!d) return;

  document.getElementById('ph-eyebrow').innerHTML = `Day ${String(n).padStart(2,'0')} of ${DAYS.length}`;
  document.getElementById('ph-title').textContent = d.title || "Daily Plan";
  
  const location = d.destination || d.location || "Egypt";
  const activities = d.activities || [];

  document.getElementById('ph-meta').innerHTML = `
    <span class="ph-badge"><i class="fas fa-calendar"></i> ${d.date || ''}</span>
    <span class="ph-badge"><i class="fas fa-location-dot"></i> ${location}</span>
    <span class="ph-badge"><i class="fas fa-list"></i> ${activities.length} activities</span>`;

  const body = document.getElementById('popup-body');
  body.innerHTML = activities.map(a => `
    <div class="popup-act">
      <div class="pa-icon t-${a.type || 'monument'}"><i class="fas fa-star"></i></div>
      <div class="pa-body">
        <div class="pa-name">${a.activity || a.name || ''}</div>
        <div class="pa-type tc-${a.type || 'monument'}">${TYPE_LBL[a.type] || a.type || 'Activity'}</div>
      </div>
      <div class="pa-time">${a.time || ''}</div>
    </div>`).join('');

  document.getElementById('pf-count').innerHTML = `<strong>${activities.length}</strong> activities planned`;
  
  const ov = document.getElementById('overlay');
  ov.classList.add('open');
  document.body.style.overflow = 'hidden';

  setTimeout(() => {
    body.querySelectorAll('.popup-act').forEach((el, i) => {
      setTimeout(() => el.classList.add('show'), 80 + i * 80);
    });
  }, 200);
}

function closePopup(){
  document.getElementById('overlay').classList.remove('open');
  document.body.style.overflow='';
}

function handleOverlayClick(e){
  if(e.target.id === 'overlay') closePopup();
}

document.addEventListener('keydown',e=>{if(e.key==='Escape')closePopup()});
</script>
@endsection