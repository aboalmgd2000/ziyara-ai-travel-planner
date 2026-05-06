@extends('layouts.admin')

@section('content')
<style>
    /* ... الاستايلات الخاصة بك كما هي ... */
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
    .day-box { background: #fff; border: 1px solid #e2e8f0 !important; border-radius: 15px; padding: 20px !important; transition: 0.3s; position: relative; margin-bottom: 20px; }
    .day-box h6 { color: var(--secondary); font-weight: 800; margin-bottom: 15px; background: #E1F5EE; display: inline-block; padding: 5px 15px; border-radius: 50px; font-size: 13px; }
    .btn-success { background: var(--primary) !important; border: none !important; border-radius: 12px !important; padding: 15px 40px !important; font-weight: 700 !important; box-shadow: 0 10px 20px rgba(8, 80, 65, 0.2) !important; }
    #add-day { background: #f1f5f9; color: #475569; border: 1px dashed #cbd5e1; width: 100%; padding: 15px; border-radius: 12px; font-weight: 600; transition: 0.3s; margin-bottom: 20px; }
</style>

<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>تعديل الرحلة: {{ $package->title }}</h4>
            <a href="{{ route('admin.packages.index') }}" class="btn btn-outline-secondary btn-sm">رجوع للكل</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.packages.update', $package->id) }}" method="POST" enctype="multipart/form-data">
                @csrf 
                @method('PUT')
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label>عنوان الرحلة</label>
                        <input type="text" name="title" value="{{ $package->title }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label>نوع السياحة (Category)</label>
                        <select name="category" class="form-control" required>
                            <option value="pharaonic" {{ $package->category == 'pharaonic' ? 'selected' : '' }}>سياحة فرعونية</option>
                            <option value="beach" {{ $package->category == 'beach' ? 'selected' : '' }}>سياحة ساحلية</option>
                            <option value="religious" {{ $package->category == 'religious' ? 'selected' : '' }}>سياحة دينية</option>
                            <option value="adventure" {{ $package->category == 'adventure' ? 'selected' : '' }}>سياحة مغامرات</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4">
                        <label>الوجهة الرئيسية</label>
                        <input type="text" name="main_destination" value="{{ $package->main_destination }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label>السعر ($)</label>
                        <input type="number" name="price" value="{{ $package->price }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label>المدة (أيام)</label>
                        <input type="number" name="duration" value="{{ $package->duration }}" class="form-control" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label>تحديث صورة الغلاف</label>
                    <input type="file" name="image" class="form-control">
                    @if($package->image)
                        <div class="mt-2 text-muted small">الصورة الحالية: <img src="{{ asset('storage/'.$package->image) }}" width="60" class="rounded shadow-sm"></div>
                    @endif
                </div>

                <hr>
                <h5><i class="fas fa-edit"></i> تعديل البرنامج اليومي</h5>
                
                <div id="itinerary-wrapper">
                    @php 
                        $itinerary = is_string($package->itinerary) ? json_decode($package->itinerary, true) : $package->itinerary;
                        $itinerary = $itinerary ?? [];
                    @endphp
                    
                    @foreach($itinerary as $idx => $day)
                    <div class="day-box border">
                        <h6>اليوم {{ $idx + 1 }}</h6>
                        <div class="mb-2">
                            <label>اختر الوجهة (المكان)</label>
                            <select name="itinerary[{{ $idx }}][destination_id]" class="form-control" required>
                                <option value="">-- اختر المكان --</option>
                                @foreach($destinations as $dest)
                                   <option value="{{ $dest->id }}" 
                                    {{ (isset($day['destination_id']) && $day['destination_id'] == $dest->id) ? 'selected' : '' }}>
                                    {{ $dest->name }}
                                   </option>
                                @endforeach
                            </select>
                        </div>
                        <label>الأنشطة</label>
                        <textarea name="itinerary[{{ $idx }}][activities]" class="form-control" rows="2">{{ $day['activities'] ?? '' }}</textarea>
                    </div>
                    @endforeach
                </div>

                <button type="button" id="add-day" class="btn btn-sm">+ إضافة يوم جديد للبرنامج</button>

                <div class="text-center mt-5">
                    <button type="submit" class="btn btn-success px-5">تحديث الرحلة الآن</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // بنبدأ العد من عدد الأيام الموجودة فعلياً
    let dayIdx = {{ count($itinerary) }};
    const destinations = @json($destinations); 

    document.getElementById('add-day').addEventListener('click', function() {
        let wrapper = document.getElementById('itinerary-wrapper');
        
        let options = '<option value="">-- اختر المكان --</option>';
        destinations.forEach(dest => {
            options += `<option value="${dest.id}">${dest.name}</option>`;
        });

        let html = `
            <div class="day-box border">
                <h6>اليوم ${dayIdx + 1}</h6>
                <div class="mb-2">
                    <label>اختر الوجهة (المكان)</label>
                    <select name="itinerary[${dayIdx}][destination_id]" class="form-control" required>
                        ${options}
                    </select>
                </div>
                <label>الأنشطة</label>
                <textarea name="itinerary[${dayIdx}][activities]" class="form-control" rows="2" placeholder="ماذا سنفعل؟"></textarea>
            </div>`;
        
        wrapper.insertAdjacentHTML('beforeend', html);
        dayIdx++;
    });
</script>
@endsection