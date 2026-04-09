<x-layout>
    <x-slot:heading>
    Log In 
    </x-slot:heading>

    <form method="POST" action="/login" class="ml-1">
        @csrf

            <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
          <div class="col-span-full">
            <x-form-label for="email">Email</x-form-label>  
            <x-form-input required id="email" name="email" 
            type="email"
            :value="old('email')"
            required />
            <x-form-error name="email" />
        </div>
      </div>  
      <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
          <div class="col-span-full">
            <x-form-label for="password">Password</x-form-label>  
            <x-form-input required id="password" name="password" 
            type="password"
            required />
            <x-form-error name="password" />
        </div>
      </div>  



    </div>
  </div>
  </div>

  <div class="mt-6 mr-6 pb-6 flex items-center justify-end gap-x-6">
    <a href="/" class="text-sm/6 font-semibold text-black">Cancel</a>
<x-form-button>Log In</x-form-button>
  </div>
</form>

</x-layout>