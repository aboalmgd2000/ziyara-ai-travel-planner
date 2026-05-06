<div id="bookModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:9999;align-items:center;justify-content:center;backdrop-filter:blur(5px);">
    <div style="background:white;border-radius:1.2rem;padding:40px;max-width:460px;width:90%;position:relative;">
        <button onclick="closeBookModal()" style="position:absolute;top:16px;right:18px;background:none;border:none;font-size:1.4rem;cursor:pointer;color:#999;">✕</button>
        <div style="text-align:center;margin-bottom:24px;">
            <div style="font-size:3rem;margin-bottom:12px;">🎉</div>
            <div style="font-family:'Volkhov',serif;font-size:1.4rem;color:#181E4B;" id="modalTripName">Trip Name</div>
        </div>
        <div style="display:flex;flex-direction:column;gap:12px;">
            <input type="text" placeholder="Full Name" style="padding:13px 16px;border:2px solid #EBEBEB;border-radius:10px;">
            <input type="email" placeholder="Email Address" style="padding:13px 16px;border:2px solid #EBEBEB;border-radius:10px;">
            <button onclick="confirmBooking()" style="padding:14px;background:#F1A501;color:white;border:none;border-radius:50px;font-weight:700;cursor:pointer;">Confirm Booking ✓</button>
        </div>
    </div>
</div>

<div id="successModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:9999;align-items:center;justify-content:center;backdrop-filter:blur(5px);">
    <div style="background:white;border-radius:1.2rem;padding:50px 40px;max-width:400px;width:90%;text-align:center;">
        <div style="font-size:4rem;margin-bottom:16px;">✅</div>
        <h3>Booking Confirmed!</h3>
        <button onclick="document.getElementById('successModal').style.display='none'" style="margin-top:20px;padding:10px 30px;background:#F1A501;color:white;border:none;border-radius:50px;cursor:pointer;">Sounds Great! 🎉</button>
    </div>
</div>