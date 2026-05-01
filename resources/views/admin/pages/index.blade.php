<x-layouts.admin>

  <h1>Seiten</h1>

  <a href="{{ route('admin.pages.create') }}">
    Neue Seite erstellen
  </a>

  @if(session('success'))
  <p>{{ session('success') }}</p>
  @endif

  <table>
    <thead>
      <tr>
        <th>Titel</th>
        <th>Slug</th>
        <th>Status</th>
        <th>Erstellt</th>
        <th>Aktionen</th>
      </tr>
    </thead>
    <tbody>
      @foreach($pages as $page)
      <tr>
        <td>{{ $page->title }}</td>
        <td>{{ $page->slug }}</td>
        <td>{{ $page->status }}</td>
        <td>{{ $page->created_at->format('d.m.Y H:i') }}</td>
        <td>
          <a href="{{ route('admin.pages.show', $page) }}">Anzeigen</a>
          <a href="{{ route('admin.pages.edit', $page) }}">Bearbeiten</a>

          <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" style="display:inline;">
            @csrf
            @method('DELETE')

            <button type="submit" onclick="return confirm('Seite wirklich löschen?')">
              Löschen
            </button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>

  {{ $pages->links() }}

</x-layouts.admin>