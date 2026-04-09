<x-layout>
    <x-slot:heading>
    Create Job    
    </x-slot:heading>

    <form method="POST" action="/jobs" class="ml-1">
        @csrf

  <div class="space-y-12">
    <div class="border-b border-white/10 pb-12">
      <h2 class="text-base/7 font-semibold text-black">Create A New Job Listing</h2>
      <p class="mt-1 text-sm/6 text-gray-600">We just need the following details:</p>
      
      <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
          <div class="col-span-full">
            <x-form-label for="title">Title</x-form-label>  

            <x-form-input id="title" name="title" placeholder="Shift Leader" required />

            <x-form-error name="salary" />
        </div>
      </div>

      <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
          <div class="col-span-full">
            <x-form-label for="salary">Salary</x-form-label>  

            <x-form-input id="salary" name="salary" placeholder="£28,000" required />

            <x-form-error name="salary" />
        </div>
      </div>      
    </div>
  </div>
  </div>

  <div class="mt-6 mr-6 pb-6 flex items-center justify-end gap-x-6">
    <button type="button" class="text-sm/6 font-semibold text-black">Cancel</button>
<x-form-button>Save</x-form-button>
  </div>
</form>

</x-layout>