<form method="get" action="{{ url()->current() }}">
  @if (request('view') === 'term')<input name="view" value="term" type="hidden">@endif
  <select class="term-select" name="semester_id" aria-label="Học kỳ" onchange="this.form.submit()">
    @forelse ($semesters as $term)
      <option value="{{ $term->id }}" @selected($semester?->is($term))>{{ $term->displayName() }}</option>
    @empty
      <option>Chưa có học kỳ</option>
    @endforelse
  </select>
</form>
