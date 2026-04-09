<x-layout>
    <x-slot:heading>
    Edit Job: {{ $job->title }}  
    </x-slot:heading>

    <form method="POST" action="/jobs/{{ $job->id }}" class="ml-1">
        @csrf
        @method('PATCH')

  <div class="space-y-12">
    <div class="border-b border-white/10 pb-12">

      <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
        <div class="sm:col-span-4">
          <label for="title" class="block text-sm/6 font-medium text-black">Title</label>
          <div class="mt-2">        
                    <input 
                    id="title" 
                    type="text" 
                    name="title" 
                    placeholder="Shift Leader" class="block min-w-0 grow bg-transparent py-1.5 pr-3 pl-3 text-base text-black placeholder:text-gray-500 focus:outline-none sm:text-sm/6 border border-grey-600" 
                    value="{{ $job->title }}"
                    required />
              @error('title')
                <p class="text-red-500 text-xs font-semibold mt-1 mb-1">{{ $message }}</p>
              @enderror
            </div>
          </div>
        </div>

        <div class="col-span-full">
          <label for="salary" class="block text-sm/6 font-medium text-black">Salary</label>
          <div class="mt-2">
                    <input 
                    id="salary" 
                    type="text" 
                    name="salary" 
                    placeholder="£50,000pa" 
                    class="block min-w-0 grow bg-transparent py-1.5 pr-3 pl-3 text-base text-black placeholder:text-gray-500 focus:outline-none sm:text-sm/6 border border-grey-600" 
                    value="{{ $job->salary }}"
                    required />
              @error('salary')
                <p class="text-red-500 text-xs font-semibold mt-1 mb-1">{{ $message }}</p>
              @enderror
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class=" ml-8 mt-6 mr-6 pb-6 flex items-center justify-between gap-x-6">

<div class="mt-6 mr-6 pb-6 flex items-center justify-end gap-x-6">    
    <a href="/jobs/{{ $job->id }}" class="text-sm/6 font-semibold text-black">Cancel</a>
    <button type="submit" class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-black focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Update</button>
</div>
<div>
    <button form="delete-form" class="mr-4 px-3 py-2 text-red-500 text-sm text-d border border-red-500 rounded">Delete</button>
    </div>
  </div>
</form>

{{-- here the delete button is inside the edit form, but a form can only use 1 http method. We create a second form below, wiht class set to hidden, and assiciate it wiht the button via the id --}}
<form method="POST" action="/jobs/{{ $job->id }}" id="delete-form" class="hidden" >
    @csrf
    @method('DELETE')
</form>
</x-layout>