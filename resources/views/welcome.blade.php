<!DOCTYPE html>
<html lang="ru">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация пользователя</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="https://unpkg.com/vue-router@4/dist/vue-router.global.js"></script>
    </head>
<body class="min-h-screen bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 flex items-center justify-center p-4">
    <div id="app" class="w-full max-w-md">
        <router-view></router-view>
    </div>
    <script>
        const { createApp } = Vue;
        const { createRouter, createWebHashHistory } = VueRouter;
        const RegistrationForm = {
            data() {
                return {
                    form: {
                        email: '',
                        password: '',
                        gender: ''
                    },
                    errors: {},
                    showPassword: false,
                    loading: false
                }
            },
            methods: {
                validateEmail(email) {
                    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    return re.test(email);
                },
                validateForm() {
                    this.errors = {};
                    
                    if (!this.form.email) {
                        this.errors.email = 'Email обязателен';
                    } else if (!this.validateEmail(this.form.email)) {
                        this.errors.email = 'Введите корректный email';
                    }
                    
                    if (!this.form.password) {
                        this.errors.password = 'Пароль обязателен';
                    } else if (this.form.password.length < 8) {
                        this.errors.password = 'Пароль должен содержать минимум 8 символов';
                    }
                    
                    if (!this.form.gender) {
                        this.errors.gender = 'Выберите пол';
                    }
                    
                    return Object.keys(this.errors).length === 0;
                },
                togglePassword() {
                    this.showPassword = !this.showPassword;
                },
                async submitForm() {
                    if (!this.validateForm()) {
                        return;
                    }
                    
                    this.loading = true;
                    
                    try {
                        const response = await fetch('/api/registration', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(this.form)
                        });
                        
                        const data = await response.json();
                        
                        console.log('Запрос регистрации:', {
                            url: '/api/registration',
                            method: 'POST',
                            body: this.form,
                            response: data
                        });
                        
                        if (data.success) {
                            this.$router.push(`/profile/${data.data.user.id}`);
                        } else {
                            alert('Ошибка регистрации: ' + data.message);
                        }
                    } catch (error) {
                        console.error('Ошибка:', error);
                        alert('Произошла ошибка при регистрации');
                    } finally {
                        this.loading = false;
                    }
                }
            },
            template: `
                <div class="bg-white rounded-xl shadow-2xl p-8">
                    <h1 class="text-3xl font-bold text-center text-gray-800 mb-8">Регистрация</h1>
                    <form @submit.prevent="submitForm" class="space-y-6">
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email:</label>
                            <input 
                                type="email" 
                                id="email"
                                v-model="form.email"
                                :class="errors.email ? 'border-red-500 focus:border-red-500' : 'border-gray-300 focus:border-indigo-500'"
                                class="w-full px-4 py-3 border-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-200 transition-colors"
                                placeholder="Введите email"
                            >
                            <div v-if="errors.email" class="text-red-500 text-sm mt-1">@{{ errors.email }}</div>
                        </div>
                        
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Пароль:</label>
                            <div class="relative">
                                <input 
                                    :type="showPassword ? 'text' : 'password'"
                                    id="password"
                                    v-model="form.password"
                                    :class="errors.password ? 'border-red-500 focus:border-red-500' : 'border-gray-300 focus:border-indigo-500'"
                                    class="w-full px-4 py-3 pr-12 border-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-200 transition-colors"
                                    placeholder="Введите пароль"
                                >
                                <button type="button" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700 text-sm" @click="togglePassword">
                                    @{{ showPassword ? 'Скрыть' : 'Показать' }}
                                </button>
                            </div>
                            <div v-if="errors.password" class="text-red-500 text-sm mt-1">@{{ errors.password }}</div>
                        </div>
                        
                        <div>
                            <label for="gender" class="block text-sm font-medium text-gray-700 mb-2">Пол:</label>
                            <select 
                                id="gender"
                                v-model="form.gender"
                                :class="errors.gender ? 'border-red-500 focus:border-red-500' : 'border-gray-300 focus:border-indigo-500'"
                                class="w-full px-4 py-3 border-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-200 transition-colors"
                            >
                                <option value="">Выберите пол</option>
                                <option value="мужчина">Мужчина</option>
                                <option value="женщина">Женщина</option>
                            </select>
                            <div v-if="errors.gender" class="text-red-500 text-sm mt-1">@{{ errors.gender }}</div>
                        </div>
                        
                        <button type="submit" :disabled="loading" class="w-full bg-gradient-to-r from-indigo-500 to-purple-600 text-white py-3 px-6 rounded-lg font-semibold hover:from-indigo-600 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-indigo-200 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200 transform hover:scale-105">
                            <span v-if="loading" class="inline-block w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin mr-2"></span>
                            @{{ loading ? 'Регистрация...' : 'Зарегистрироваться' }}
                        </button>
                    </form>
                </div>
            `
        };

        const UserProfile = {
            data() {
                return {
                    user: null,
                    loading: true,
                    error: null
                }
            },
            async mounted() {
                await this.loadUser();
            },
            methods: {
                async loadUser() {
                    const userId = this.$route.params.id;
                    
                    try {
                        const response = await fetch(`/api/profile/${userId}`);
                        const data = await response.json();
                        
                        console.log('Запрос профиля:', {
                            url: `/api/profile/${userId}`,
                            method: 'GET',
                            response: data
                        });
                        
                        if (data.success) {
                            this.user = data.data.user;
                        } else {
                            this.error = data.message;
                        }
                    } catch (error) {
                        console.error('Ошибка:', error);
                        this.error = 'Произошла ошибка при загрузке профиля';
                    } finally {
                        this.loading = false;
                    }
                },
                goBack() {
                    this.$router.push('/');
                }
            },
            template: `
                <div class="bg-white rounded-xl shadow-2xl p-8">
                    <div class="text-center mb-8">
                        <h1 class="text-3xl font-bold text-gray-800">Профиль пользователя</h1>
                    </div>
                    
                    <div v-if="loading" class="text-center py-8">
                        <div class="inline-block w-8 h-8 border-4 border-indigo-500 border-t-transparent rounded-full animate-spin mb-4"></div>
                        <p class="text-gray-600">Загрузка...</p>
                </div>
                    
                    <div v-else-if="error" class="text-center py-8">
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                            <p class="text-red-600">@{{ error }}</p>
                        </div>
                        <button class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition-colors" @click="goBack">Вернуться</button>
                    </div>
                    
                    <div v-else-if="user" class="space-y-6">
                        <div class="bg-gray-50 rounded-lg p-6">
                            <div class="grid grid-cols-1 gap-4">
                                <div class="flex justify-between items-center py-3 border-b border-gray-200 last:border-b-0">
                                    <span class="font-semibold text-gray-700">ID:</span>
                                    <span class="text-gray-600">@{{ user.id }}</span>
                                </div>
                                <div class="flex justify-between items-center py-3 border-b border-gray-200 last:border-b-0">
                                    <span class="font-semibold text-gray-700">Email:</span>
                                    <span class="text-gray-600">@{{ user.email }}</span>
                                </div>
                                <div class="flex justify-between items-center py-3 border-b border-gray-200 last:border-b-0">
                                    <span class="font-semibold text-gray-700">Пол:</span>
                                    <span class="text-gray-600">@{{ user.gender }}</span>
                                </div>
                                <div class="flex justify-between items-center py-3 border-b border-gray-200 last:border-b-0">
                                    <span class="font-semibold text-gray-700">Дата регистрации:</span>
                                    <span class="text-gray-600">@{{ new Date(user.created_at).toLocaleString('ru-RU') }}</span>
                                </div>
                                <div class="flex justify-between items-center py-3">
                                    <span class="font-semibold text-gray-700">Последнее обновление:</span>
                                    <span class="text-gray-600">@{{ new Date(user.updated_at).toLocaleString('ru-RU') }}</span>
                                </div>
                </div>
        </div>

                        <button class="w-full bg-gray-500 hover:bg-gray-600 text-white py-3 px-6 rounded-lg font-semibold transition-colors" @click="goBack">
                            Вернуться к регистрации
                        </button>
                    </div>
                </div>
            `
        };
        const routes = [
            { path: '/', component: RegistrationForm },
            { path: '/profile/:id', component: UserProfile }
        ];

        const router = createRouter({
            history: createWebHashHistory(),
            routes
        });
        const app = createApp({});
        app.use(router);
        app.mount('#app');
    </script>
    </body>
</html>
