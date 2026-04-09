<x-layout>
    <x-slot:heading>
    Register  
    </x-slot:heading>

    <form method="POST" action="/register" class="ml-1">
        @csrf

  <div class="space-y-12">
    <div class="border-b border-white/10 pb-12">
      <div class=" grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
          <div class="col-span-full">
            <x-form-label for="first_name">First Name</x-form-label>  
            <x-form-input required id="first_name" name="first_name"  required />
            <x-form-error name="first_name" />
        </div>
      </div>

      <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
          <div class="col-span-full">
            <x-form-label for="last_name">Last Name</x-form-label>  
            <x-form-input required id="last_name" name="last_name" 
            required />
            <x-form-error name="last_name" />
        </div>
      </div>      

            <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
          <div class="col-span-full">
            <x-form-label for="email">Email</x-form-label>  
            <x-form-input required id="email" name="email" 
            type="email"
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

                  <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
          <div class="col-span-full">
            <x-form-label for="password_confirmation">Confirm Password</x-form-label>  
            <x-form-input required id="password_confirmation" name="password_confirmation"
            type="password"
            required />
            <x-form-error name="password_confirmation" />
        </div>
      </div>  

    </div>
  </div>
  </div>

  <div class="mt-6 mr-6 pb-6 flex items-center justify-end gap-x-6">
    <a href="/" class="text-sm/6 font-semibold text-black">Cancel</a>
<x-form-button>Register</x-form-button>
  </div>
</form>

</x-layout>