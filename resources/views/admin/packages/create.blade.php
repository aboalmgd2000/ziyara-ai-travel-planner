@extends('layouts.admin')

@section('content')
<style>
    /* ... نفس الاستايل اللي انت حاطه بالظبط بدون تغيير ... */
    :root { --primary: #085041; --secondary: #1D9E75; }
    .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); background: #fff; margin-top: 20px; }
    .card-header { background: #fff; border-bottom: 1px solid #f1f5f9; padding: 25px; border-radius: 20px 20px 0 0 !important; }
    .card-header h4 { color: var(--primary); font-weight: 800; margin: 0; font-size: 22px; }
    .card-body { padding: 35px; }
    label { font-weight: 600; color: #4a5568; margin-bottom: 10px; font-size: 14px; display: block; }
    .form-control { border-radius: 12px; border: 1px solid #e2e8f0; padding: 12px 15px; transition: 0.3s; font-size: 15px; background: #f8fafc; }
    .form-control:focus { border-color: var(--secondary); box-shadow: 0 0 0 4px rgba(29, 158, 117, 0.1); background: #fff; }
    hr { margin: 40px 0; border-color: #f1f5f9; opacity: 1; }
    h5 { color: var(--primary); font-weight: 700; margin-bottom: 25px; display: flex; align-items: center; gap: 10px; }
    .day-box { background: #fff; border: 1px solid #e2e8f0 !important; border-radius: 15px; padding: 20px !important; transition: 0.3s; position: relative; animation: slideUp 0.4s ease-out; }
    .day-box h6 { color: var(--secondary); font-weight: 800; margin-bottom: 15px; background: #E1F5EE; display: inline-block; padding: 5px 15px; border-radius: 50px; font-size: 13px; }
    #add-day { background: #f1f5f9; color: #475569; border: 1px dashed #cbd5e1; width: 100%; padding: 15px; border-radius: 12px; font-weight: 600; transition: 0.3s; }
    .btn-success { background: var(--primary) !important; border: none !important; border-radius: 12px !important; padding: 15px 40px !important; font-weight: 700 !important; box-shadow: 0 10px 20px rgba(8, 80, 65, 0.2) !important; }
    @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div class="container">
    <div class="card">
        <div class="card-header"><h4>إضافة رحلة ملكية جديدة</h4></div>
        <div class="card-body">
            <form action="{{ route('admin.packages.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label>عنوان الرحلة</label>
                        <input type="text" name="title" class="form-control" placeholder="مثلاً: مغامرة أسوان والنوبة" required>
                    </div>
                    <div class="col-md-6">
                        <label>نوع السياحة (Category)</label>
                        <select name="category" class="form-control" required>
                            <option value="">-- اختر النوع --</option>
                            <option value="pharaonic">سياحة فرعونية</option>
                            <option value="beach">سياحة ساحلية</option>
                            <option value="religious">سياحة دينية</option>
                            <option value="adventure">سياحة مغامرات</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4">
                        <label>الوجهة الرئيسية</label>
                        <input type="text" name="main_destination" class="form-control" placeholder="مثلاً: الأقصر" required>
                    </div>
                    <div class="col-md-4">
                        <label>السعر ($)</label>
                        <input type="number" name="price" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label>المدة (أيام)</label>
                        <input type="number" name="duration" class="form-control" required>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label>نقطة البداية</label>
                        <input type="text" name="start_location" class="form-control" placeholder="مطار القاهرة">
                    </div>
                    <div class="col-md-6">
                        <label>نقطة النهاية</label>
                        <input type="text" name="end_location" class="form-control" placeholder="مطار أسوان">
                    </div>
                </div>

                <div class="mb-4">
                    <label>صورة الغلاف (Package Cover)</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="mb-4">
                    <label>وصف الرحلة</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="وصف جذاب للرحلة..."></textarea>
                </div>

                <hr>
                <h5><i class="fas fa-route"></i> برنامج الرحلة اليومي (Itinerary)</h5>
                
                <div id="itinerary-wrapper">
                    <div class="day-box border p-3 mb-3">
                        <h6>اليوم 1</h6>
                        <div class="mb-2">
                            <label>اختر الوجهة (المكان)</label>
                            <select name="itinerary[0][destination_id]" class="form-control" required>
                                <option value="">-- اختر من الوجهات المتاحة --</option>
                                @foreach($destinations as $dest)
                                    <option value="{{ $dest->id }}">{{ $dest->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <label>الأنشطة</label>
                        <textarea name="itinerary[0][activities]" class="form-control" placeholder="ماذا سنفعل في هذا اليوم؟"></textarea>
                    </div>
                </div>

                <button type="button" id="add-day" class="btn btn-secondary btn-sm mb-4">+ إضافة يوم جديد للبرنامج</button>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-success px-5">حفظ ونشر الباكدج</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    let dayIdx = 1;
    // تحويل الوجهات لـ JSON عشان الجافاسكريبت يشوفها
    const destinations = @json($destinations); 

    document.getElementById('add-day').addEventListener('click', function() {
        let wrapper = document.getElementById('itinerary-wrapper');
        
        // بناء الـ Options بتاعة الـ Select
        let options = '<option value="">-- اختر من الوجهات المتاحة --</option>';
        destinations.forEach(dest => {
            options += `<option value="${dest.id}">${dest.name}</option>`;
        });

        let html = `
            <div class="day-box border p-3 mb-3">
                <h6>اليوم ${dayIdx + 1}</h6>
                <div class="mb-2">
                    <label>اختر الوجهة (المكان)</label>
                    <select name="itinerary[${dayIdx}][destination_id]" class="form-control" required>
                        ${options}
                    </select>
                </div>
                <label>الأنشطة</label>
                <textarea name="itinerary[${dayIdx}][activities]" class="form-control" placeholder="ماذا سنفعل في هذا اليوم؟"></textarea>
            </div>`;
        
        wrapper.insertAdjacentHTML('beforeend', html);
        dayIdx++;
    });
</script>
@endsection