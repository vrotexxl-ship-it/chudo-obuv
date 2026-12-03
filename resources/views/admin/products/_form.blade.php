@csrf
<label class="block mt-2">Категория
    <select name="category_id" required class="w-full border rounded p-2 mt-1">
        @foreach($categories as $c)
            <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id ?? '') == $c->id)>
                {{ $c->name }} / {{ $c->subcategory }}
            </option>
        @endforeach
    </select>
</label>
<label class="block mt-2">Название
    <input type="text" name="name" required value="{{ old('name', $product->name ?? '') }}" class="w-full border rounded p-2 mt-1">
</label>
<label class="block mt-2">Производитель
    <input type="text" name="manufacturer" required value="{{ old('manufacturer', $product->manufacturer ?? '') }}" class="w-full border rounded p-2 mt-1">
</label>
<label class="block mt-2">Имя файла изображения
    <input type="text" name="image" value="{{ old('image', $product->image ?? '') }}" class="w-full border rounded p-2 mt-1"
           placeholder="IMG_KS_195217.png">
</label>
<label class="block mt-2">Описание
    <textarea name="description" rows="3" class="w-full border rounded p-2 mt-1">{{ old('description', $product->description ?? '') }}</textarea>
</label>
<label class="block mt-2">Состав
    <textarea name="composition" rows="3" class="w-full border rounded p-2 mt-1">{{ old('composition', $product->composition ?? '') }}</textarea>
</label>
<label class="block mt-2">Цена
    <input type="number" step="0.01" name="price" required value="{{ old('price', $product->price ?? '') }}" class="w-full border rounded p-2 mt-1">
</label>