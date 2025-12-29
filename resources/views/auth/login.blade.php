<!DOCTYPE html>
<html lang="id">

<head>
    @include('includes.head')
</head>

<body class="min-h-screen flex flex-col">
    <!-- Gunakan header yang sama seperti di app.blade.php -->
    @include('layouts.header')

    <main class="flex-1 flex items-center justify-center bg-gradient-to-b from-background to-muted/20">
        <div class="w-full max-w-md mx-4">
            <!-- Login Card -->
            <div class="bg-card border border-border rounded-xl shadow-lg p-8">
                <!-- Logo -->
                <div class="text-center mb-8">
                    <div class="inline-flex items-center justify-center h-16 w-16 rounded-full bg-primary/10 mb-4">
                        <i data-lucide="shield" class="h-8 w-8 text-primary"></i>
                    </div>
                    <h2 class="text-2xl font-heading font-bold uppercase tracking-wider text-foreground">
                        Login Anggota
                    </h2>
                    <p class="text-sm text-muted-foreground mt-2">
                        Masuk menggunakan akun anggota tim esport
                    </p>
                </div>

                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-foreground mb-2">
                            Email Address
                        </label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                            autocomplete="username"
                            class="w-full px-4 py-3 rounded-lg border border-border bg-background text-foreground placeholder-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-colors @error('email') border-red-500 @enderror"
                            placeholder="anggota@gmail.com">
                        @error('email')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-foreground mb-2">
                            Password
                        </label>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                            class="w-full px-4 py-3 rounded-lg border border-border bg-background text-foreground placeholder-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-colors @error('password') border-red-500 @enderror"
                            placeholder="••••••••">
                        @error('password')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember_me" type="checkbox" name="remember"
                                class="h-4 w-4 text-primary border-border rounded focus:ring-primary">
                            <label for="remember_me" class="ml-2 text-sm text-muted-foreground">
                                Ingat saya
                            </label>
                        </div>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                                class="text-sm text-primary hover:text-primary/80 transition-colors">
                                Lupa password?
                            </a>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                        class="w-full inline-flex items-center justify-center px-6 py-3 bg-primary text-primary-foreground font-medium rounded-lg hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition-colors">
                        <i data-lucide="log-in" class="h-4 w-4 mr-2"></i>
                        Login
                    </button>

                    <!-- Demo Accounts -->
                    <div class="text-center pt-4 border-t border-border">
                        <p class="text-sm text-muted-foreground mb-2">Akun demo:</p>
                        <div class="grid grid-cols-1 gap-2 text-xs">
                            <div class="bg-muted/50 p-2 rounded">
                                <div class="font-medium">Anggota</div>
                                <div>anggota@gmail.com / anggota123</div>
                            </div>
                            <div class="bg-muted/50 p-2 rounded">
                                <div class="font-medium">Anggota 2</div>
                                <div>agus@gmail.com / agus123</div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Back to Home -->
            <div class="text-center mt-6">
                <a href="{{ route('home') }}"
                    class="inline-flex items-center text-sm text-muted-foreground hover:text-foreground transition-colors">
                    <i data-lucide="arrow-left" class="h-4 w-4 mr-2"></i>
                    Kembali ke beranda
                </a>
            </div>
        </div>
    </main>

    @include('layouts.footer')

    @include('includes.scripts')

    <script>
        // Initialize Lucide icons
        lucide.createIcons();
    </script>
</body>

</html>