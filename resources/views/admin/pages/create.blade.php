<x-layouts.admin>

  <h1>Neue Seite erstellen</h1>

  <form method="POST" action="{{ route('admin.pages.store') }}">
    @csrf

    <label>Titel</label>
    <input type="text" name="title" value="{{ old('title') }}" required>
    @error('title') <p>{{ $message }}</p> @enderror

    <label>Slug</label>
    <input type="text" name="slug" value="{{ old('slug') }}">
    @error('slug') <p>{{ $message }}</p> @enderror

    <label>Description</label>
    <textarea name="description">{{ old('description') }}</textarea>

    <label>Content</label>
    <textarea name="content" rows="10">{{ old('content') }}</textarea>

    <label>Status</label>
    <select name="status">
      <option value="draft" @selected(old('status')==='draft' )>Draft</option>
      <option value="published" @selected(old('status')==='published' )>Published</option>
      <option value="archived" @selected(old('status')==='archived' )>Archived</option>
    </select>

    <button type="submit">Speichern</button>
  </form>
</x-layouts.admin>