@props(['action'])

<form action="{{ $action }}" method="POST" class="inline"
      onsubmit="return confirm('Are you sure you want to delete this record?')">
    @csrf
    @method('DELETE')
    <button type="submit"
            class="inline-flex items-center px-3 py-1.5 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700 cursor-pointer">
        Delete
    </button>
</form>