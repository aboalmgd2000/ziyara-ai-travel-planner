@extends('layouts.admin')

@section('content')
<div style="padding: 30px; font-family: 'Segoe UI', sans-serif;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2 style="font-weight: 700; color: #1a202c; margin: 0;">Destination Details</h2>
        <a href="{{ route('admin.destinations.index') }}" style="text-decoration: none; color: #4a5568; font-weight: 600;">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>

    <div style="display: flex; gap: 30px; flex-wrap: wrap;">
        
        <div style="flex: 1; min-width: 350px;">
            <div style="background: white; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); overflow: hidden;">
                <div style="height: 300px; background: #eee; display: flex; align-items: center; justify-content: center; overflow: hidden; position: relative;">
                    @if($destination->image)
                        <img src="{{ asset('storage/' . $destination->image) }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <i class="fas fa-image" style="font-size: 5rem; color: #cbd5e0;"></i>
                    @endif
                    
                    @if($destination->is_featured)
                        <span style="position: absolute; top: 15px; left: 15px; background: #F1A501; color: #fff; padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; box-shadow: 0 2px 5px rgba(0,0,0,0.2);">
                            <i class="fas fa-star"></i> Featured
                        </span>
                    @endif
                </div>
                
                <div style="padding: 25px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                        <h3 style="margin: 0; color: #085041;">{{ $destination->name }}</h3>
                        <span style="background: #E1F5EE; color: #085041; padding: 5px 15px; border-radius: 20px; font-weight: 700;">
                            ${{ $destination->price }}
                        </span>
                    </div>
                    <p style="color: #718096; margin-bottom: 15px;"><i class="fas fa-map-marker-alt" style="color: #F1A501;"></i> Location: {{ $destination->location ?? 'Egypt' }}</p>
                    
                    <div style="background: #FFF9EE; padding: 12px 15px; border-radius: 12px; display: flex; align-items: center; gap: 10px; border: 1px solid #FEF3C7;">
                        <i class="fas fa-vr-cardboard" style="color: #92400E; font-size: 1.2rem;"></i>
                        <span style="color: #92400E; font-weight: 600; flex: 1;">360° Virtual Tour</span>
                        @if($destination->image_360)
                            <span style="background: #48BB78; color: white; font-size: 0.75rem; padding: 3px 8px; border-radius: 10px; font-weight: bold;">Available</span>
                        @else
                            <span style="background: #CBD5E0; color: white; font-size: 0.75rem; padding: 3px 8px; border-radius: 10px; font-weight: bold;">Not Set</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div style="flex: 1.5; min-width: 400px;">
            <div style="background: white; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); padding: 30px;">
                
                <h5 style="color: #085041; border-bottom: 2px solid #f0f0f0; padding-bottom: 15px; margin-bottom: 20px;">
                    <i class="fas fa-align-left"></i> Description
                </h5>
                <div style="line-height: 1.8; color: #4a5568; font-size: 1.1rem; margin-bottom: 35px;">
                    {{ $destination->description }}
                </div>

                <h5 style="color: #085041; border-bottom: 2px solid #f0f0f0; padding-bottom: 15px; margin-bottom: 20px;">
                    <i class="fas fa-images"></i> Destination Gallery
                </h5>
                
                @if($destination->gallery && count($destination->gallery) > 0)
                    <div style="display: flex; gap: 15px; flex-wrap: wrap; margin-bottom: 35px;">
                        @foreach($destination->gallery as $img)
                            <div style="width: 100px; height: 100px; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.08); border: 2px solid #fff;">
                                <img src="{{ asset('storage/' . $img) }}" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                            </div>
                        @endforeach
                    </div>
                @else
                    <div style="margin-bottom: 35px; padding: 20px; background: #f8fafc; border-radius: 12px; color: #a0aec0; font-style: italic; text-align: center; border: 2px dashed #e2e8f0;">
                        <i class="fas fa-image" style="font-size: 2rem; margin-bottom: 10px; display: block;"></i>
                        No gallery images have been uploaded for this destination yet.
                    </div>
                @endif

                <h5 style="color: #085041; border-bottom: 2px solid #f0f0f0; padding-bottom: 15px; margin-bottom: 20px;">
                    <i class="fas fa-tools"></i> Management Actions
                </h5>
                <div style="display: flex; gap: 15px;">
                    <a href="{{ route('admin.destinations.edit', $destination->id) }}" 
                       style="flex: 1; text-align: center; padding: 12px; background: #F1A501; color: white; border-radius: 12px; text-decoration: none; font-weight: 600; box-shadow: 0 4px 10px rgba(241, 165, 1, 0.2);">
                        <i class="fas fa-edit"></i> Edit Destination
                    </a>
                    
                    <form action="{{ route('admin.destinations.destroy', $destination->id) }}" method="POST" style="flex: 1;" onsubmit="return confirm('Delete this destination?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="width: 100%; padding: 12px; background: #fff5f5; color: #c53030; border: 1px solid #feb2b2; border-radius: 12px; font-weight: 600; cursor: pointer; box-shadow: 0 4px 10px rgba(197, 48, 48, 0.1);">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                </div>
                
            </div>
        </div>

    </div>
</div>
@endsection