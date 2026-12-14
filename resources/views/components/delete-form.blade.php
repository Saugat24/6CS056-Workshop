@props(['action'])

<form action="{{ $action }}"
      method="POST"
      class="inline"
      onsubmit="return confirm('Are you sure you want to delete this record?')">

    @csrf

    @method('DELETE')

    <button type="submit" class="rounded-lg bg-red-50 px-3 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
        Delete
    </button>

</form>