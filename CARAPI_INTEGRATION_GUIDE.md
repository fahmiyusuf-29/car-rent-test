# CarAPI Integration - Setup Complete! 🚗✨

## What Was Installed:

### 1. **CarApiService** (`app/Services/CarApiService.php`)
A service class that handles all API calls to CarAPI.app with caching:
- `getMakes()` - Get all car manufacturers
- `getModels($make, $year)` - Get models for a specific make
- `getTrims($make, $model, $year)` - Get trim levels
- `getYears()` - Get available years
- `getTrimDetails($trimId)` - Get detailed specs for a trim
- `getBodies()` - Get body types
- `searchCars($filters)` - Search with custom filters

### 2. **Database Migration** 
New fields added to `mobils` table:
- `year` - Car year
- `model` - Car model
- `trim` - Trim level
- `body_type` - Body style (sedan, SUV, etc.)
- `engine` - Engine specifications
- `transmission` - Transmission type
- `fuel_type` - Fuel type
- `api_trim_id` - CarAPI trim ID reference
- `api_data` - JSON field for additional API data

### 3. **Updated Mobil Model**
- Added all new fields to `$fillable`
- Added `api_data` cast to array
- Added `getFullNameAttribute()` accessor for display

### 4. **Artisan Command** (`php artisan carapi:sync`)
Command to sync car data from CarAPI:
```bash
# Sync all makes
php artisan carapi:sync

# Sync specific year
php artisan carapi:sync --year=2024

# Sync specific make
php artisan carapi:sync --make=Toyota
```

### 5. **Updated Livewire Components**
- **MobilComponent** - Full CarAPI integration with dropdowns
- **FormPesanMobil** - Display enhanced car details

---

## How to Run the Migration:

```powershell
cd "f:\laragon\www\Jaki - Coding"
php artisan migrate
```

---

## How to Use in Your Views:

### Example: Add CarAPI Dropdowns to Your Form

Add this to your `mobil-component.blade.php` form (in the create/edit section):

```blade
<!-- Year Dropdown -->
<div class="mb-3">
    <label class="form-label">Year</label>
    <select class="form-control" wire:model.live="selectedYear">
        <option value="">Select Year</option>
        @foreach($availableYears as $year)
            <option value="{{ $year }}">{{ $year }}</option>
        @endforeach
    </select>
</div>

<!-- Make Dropdown -->
<div class="mb-3">
    <label class="form-label">Make (Merk)</label>
    <select class="form-control" wire:model.live="selectedMake" @if(empty($availableYears)) disabled @endif>
        <option value="">Select Make</option>
        @foreach($availableMakes as $make)
            <option value="{{ is_array($make) ? $make['name'] : $make }}">
                {{ is_array($make) ? $make['name'] : $make }}
            </option>
        @endforeach
    </select>
</div>

<!-- Model Dropdown -->
<div class="mb-3">
    <label class="form-label">Model</label>
    <select class="form-control" wire:model.live="selectedModel" @if(empty($availableMakes)) disabled @endif>
        <option value="">Select Model</option>
        @foreach($availableModels as $model)
            <option value="{{ is_array($model) ? $model['name'] : $model }}">
                {{ is_array($model) ? $model['name'] : $model }}
            </option>
        @endforeach
    </select>
</div>

<!-- Trims (Optional) -->
@if(!empty($availableTrims))
<div class="mb-3">
    <label class="form-label">Trim Level</label>
    <select class="form-control" wire:change="selectTrim($event.target.value)">
        <option value="">Select Trim</option>
        @foreach($availableTrims as $trim)
            <option value="{{ $trim['id'] }}">
                {{ $trim['name'] }} 
                @if(isset($trim['year'])) ({{ $trim['year'] }}) @endif
            </option>
        @endforeach
    </select>
</div>
@endif

<!-- Auto-filled fields (readonly or hidden) -->
<div class="mb-3">
    <label class="form-label">Engine</label>
    <input type="text" class="form-control" wire:model="engine" readonly>
</div>

<div class="mb-3">
    <label class="form-label">Transmission</label>
    <input type="text" class="form-control" wire:model="transmission" readonly>
</div>

<div class="mb-3">
    <label class="form-label">Fuel Type</label>
    <input type="text" class="form-control" wire:model="fuel_type" readonly>
</div>
```

---

## Testing the Integration:

### 1. Run Migration
```powershell
php artisan migrate
```

### 2. Test CarAPI Service
Create a test route in `routes/web.php`:
```php
use App\Services\CarApiService;

Route::get('/test-carapi', function (CarApiService $carApi) {
    $years = $carApi->getYears();
    $makes = $carApi->getMakes(2024);
    $models = $carApi->getModels('Toyota', 2024);
    
    return [
        'years' => $years,
        'makes' => count($makes),
        'models' => $models
    ];
});
```

Visit: `http://localhost:8000/test-carapi`

### 3. Sync Car Data (Optional)
```powershell
php artisan carapi:sync --year=2024
```

---

## Display Full Car Info in Views:

In your blade templates, you can now display:

```blade
<!-- Car card with full details -->
<div class="card">
    <img src="{{ asset('storage/mobil/' . $mobil->foto) }}" alt="{{ $mobil->full_name }}">
    <div class="card-body">
        <h5>{{ $mobil->full_name }}</h5>
        <p>{{ $mobil->year }} {{ $mobil->merk }} {{ $mobil->model }}</p>
        
        @if($mobil->trim)
            <span class="badge bg-primary">{{ $mobil->trim }}</span>
        @endif
        
        @if($mobil->engine)
            <p><strong>Engine:</strong> {{ $mobil->engine }}</p>
        @endif
        
        @if($mobil->transmission)
            <p><strong>Transmission:</strong> {{ $mobil->transmission }}</p>
        @endif
        
        @if($mobil->fuel_type)
            <p><strong>Fuel:</strong> {{ $mobil->fuel_type }}</p>
        @endif
        
        <p><strong>Price:</strong> Rp {{ number_format($mobil->harga, 0, ',', '.') }}</p>
    </div>
</div>
```

---

## API Features Available:

### CarAPI.app Endpoints Used:
- ✅ `/years` - Get all available years
- ✅ `/makes` - Get car manufacturers
- ✅ `/models` - Get car models
- ✅ `/trims` - Get trim levels with full specs
- ✅ `/bodies` - Get body types
- ✅ Caching system (24 hours)
- ✅ Error handling and logging

### Data You Can Get from CarAPI:
- Make, Model, Year, Trim
- Body type (Sedan, SUV, Coupe, etc.)
- Engine specifications
- Transmission type
- Fuel type
- Horsepower
- Torque
- Drivetrain
- City/Highway MPG
- And much more!

---

## Cache Management:

Clear CarAPI cache:
```php
// In your controller or command
app(CarApiService::class)->clearCache();
```

Or clear all cache:
```powershell
php artisan cache:clear
```

---

## Next Steps:

1. ✅ Run the migration
2. ✅ Test the CarAPI service
3. ✅ Update your Livewire views with the dropdown code
4. ✅ Test creating a new car with API data
5. ✅ Style the forms as needed
6. ✅ Add more API features if needed

---

## Need Help?

- CarAPI Docs: https://carapi.app/api
- Your service is in: `app/Services/CarApiService.php`
- Your Livewire components are updated
- Migration is ready to run

## Example Usage in Controller:

```php
use App\Services\CarApiService;

public function index(CarApiService $carApi)
{
    $toyotaModels = $carApi->getModels('Toyota', 2024);
    $civicTrims = $carApi->getTrims('Honda', 'Civic', 2024);
    
    return view('cars.index', compact('toyotaModels', 'civicTrims'));
}
```

---

🎉 **Integration Complete!** You're ready to use CarAPI in your Laravel project!
