<x-layouts.admin>
  <h1>Seite bearbeiten</h1>

  <form method="POST" action="{{ route('admin.pages.update', $page) }}">
    @csrf
    @method('PUT')

    <label>Titel</label>
    <input type="text" name="title" value="{{ old('title', $page->title) }}" required>

    <label>Slug</label>
    <input type="text" name="slug" value="{{ old('slug', $page->slug) }}">

    <label>Description</label>
    <textarea name="description">{{ old('description', $page->description) }}</textarea>

    <label>Content</label>
    <textarea name="content" rows="10">{{ old('content', $page->content) }}</textarea>

    <label>Status</label>
    <select name="status">
      <option value="draft" @selected(old('status', $page->status) === 'draft')>Draft</option>
      <option value="published" @selected(old('status', $page->status) === 'published')>Published</option>
      <option value="archived" @selected(old('status', $page->status) === 'archived')>Archived</option>
    </select>

    <button type="submit">Aktualisieren</button>
  </form>
</x-layouts.admin>