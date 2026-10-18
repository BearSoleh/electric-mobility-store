@csrf
<div class="editor-grid">
<x-form-input name="name" label="Name" :value="$category->name" required maxlength="100" />
<x-form-input name="slug" label="Slug" :value="$category->slug" maxlength="120" hint="Use lowercase letters, numbers and hyphens. Leave empty on creation to generate it from the name." />
<div class="form-field field-wide"><label for="description">Description</label><textarea id="description" name="description" maxlength="10000" rows="5">{{ old('description',$category->description) }}</textarea>@error('description')<p class="field-error">{{ $message }}</p>@enderror</div>
<div class="field-wide"><input type="hidden" name="is_active" value="0"><label class="checkbox-label"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$category->is_active))>Active category</label><p class="field-hint">An inactive category hides all of its products from the storefront. Product visibility settings are kept.</p></div>
</div>
<div class="editor-actions"><button class="button button-lime" type="submit" data-submit-button data-loading-label="Saving…">Save category</button><a class="text-link" href="{{ $category->exists?route('admin.categories.show',$category):route('admin.categories.index') }}">Cancel</a></div>
