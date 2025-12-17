# How to Add a Car with CarAPI

## Yes! When you click "Tambah" (Add Car), the form now has:

### CarAPI Integration Features:

1. **Year Dropdown** - Select from years 1990-2026
2. **Make Dropdown** - After selecting year, choose from 47+ manufacturers (Toyota, Honda, BMW, etc.)
3. **Model Dropdown** - After selecting make, choose the model (Camry, Civic, etc.)
4. **Trim Dropdown** - Optional trim selection (XLE, Sport, etc.)

### What Gets Auto-Filled:

When you select a trim from the dropdown, these fields automatically populate:
- **Engine** - e.g., "2.5L 4-Cylinder"
- **Transmission** - e.g., "8-Speed Automatic"
- **Fuel Type** - e.g., "Gasoline"
- **Body Type** - Automatically mapped to Jenis (Sedan/SUV/MPV)

### Manual Entry Still Works:

You can also:
- Skip the API dropdowns and manually type everything
- Use API for some fields and manual for others
- Edit the auto-filled fields if needed

## How It Works:

1. Click **"Tambah"** button
2. **Option A - Use CarAPI:**
   - Select Year → Makes appear
   - Select Make → Models appear
   - Select Model → Trims appear
   - Select Trim → Engine, Transmission, Fuel Type auto-fill!
   
3. **Option B - Manual Entry:**
   - Just type in Merk, Model, Year manually
   - Fill in other fields
   
4. Fill in required fields:
   - Nomor Polisi
   - Jenis Mobil (Sedan/MPV/SUV)
   - Harga per Hari
   - Upload Foto
   
5. Click **"Simpan"**

## Example Flow:

```
1. Select Year: 2024
2. Select Make: Toyota
3. Select Model: Camry
4. Select Trim: XLE

✓ Engine: "2.5L 4-Cylinder" (auto-filled)
✓ Transmission: "8-Speed Automatic" (auto-filled)
✓ Fuel Type: "Gasoline" (auto-filled)

5. Enter Nomor Polisi: B 1234 XYZ
6. Select Jenis: Sedan
7. Enter Harga: 500000
8. Upload Photo
9. Click Simpan!
```

## What Changed:

### Updated Files:
- `resources/views/mobil/create.blade.php` - Added CarAPI dropdowns
- `resources/views/mobil/edit.blade.php` - Added all car detail fields

### The Form Now Has:
- ✅ 4 API dropdowns (Year, Make, Model, Trim)
- ✅ Auto-fill fields (Engine, Transmission, Fuel)
- ✅ Manual entry fields (Merk, Model, Year)
- ✅ All original fields (Nomor Polisi, Jenis, Harga, Foto)

## Try It Now!

1. Go to: `http://127.0.0.1:8000/mobil`
2. Click **"Tambah"**
3. Try selecting Year → Make → Model → Trim
4. Watch the Engine, Transmission, and Fuel Type fields auto-populate!

The API makes it super easy to add cars with accurate specifications without typing everything manually!
