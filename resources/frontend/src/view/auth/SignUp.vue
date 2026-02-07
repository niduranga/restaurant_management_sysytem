<template>
    <div class="min-h-screen flex items-center justify-center bg-gray-100 px-4">
        <div class="max-w-md w-full bg-white p-8 rounded-xl shadow-lg">
            <div class="text-center mb-10">
                <h1 class="text-3xl font-bold text-gray-800">Create an Account</h1>
                <p class="text-gray-500 mt-2">Join us and start your journey today.</p>
            </div>

            <form @submit.prevent="handleSubmit" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Full Name</label>
                    <input
                        type="text"
                        placeholder="John Doe"
                        v-model="name"
                        required
                        class="mt-1 block w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                    />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Email Address</label>
                    <input
                        type="email"
                        placeholder="you@example.com"
                        v-model="email"
                        required
                        class="mt-1 block w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                    />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Password</label>
                    <input
                        type="password"
                        placeholder="••••••••"
                        v-model="password"
                        required
                        class="mt-1 block w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                    />
                </div>

                <button
                    type="submit"
                    class="w-full py-3 px-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md transition duration-300 transform active:scale-95"
                >
                    Sign Up
                </button>
            </form>

            <p class="mt-8 text-center text-sm text-gray-600">
                Already have an account?
                <a href="#" class="text-blue-600 font-medium hover:underline">Log in</a>
            </p>
        </div>

        <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 px-4">
            <div class="bg-white rounded-2xl p-8 max-w-sm w-full text-center shadow-2xl transform transition-all">
                <div :class="modalType === 'success' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600'" class="mx-auto flex items-center justify-center h-16 w-16 rounded-full mb-4">
                    <svg v-if="modalType === 'success'" class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <svg v-else class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </div>

                <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ modalTitle }}</h3>
                <p class="text-gray-600 mb-6">{{ modalMessage }}</p>

                <button @click="showModal = false" class="w-full py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-800 transition">
                    Close
                </button>
            </div>
        </div>
    </div>
</template>

<script>
import axios from "axios";

export default {
    name: "SignUp",
    data() {
        return {
            name: '',
            email: '',
            password: '',
            showModal: false,
            modalType: 'success',
            modalTitle: '',
            modalMessage: ''
        }
    },
    methods: {
        handleSubmit() {
            const user = {
                "name": this.name,
                "email": this.email,
                "password": this.password
            }
            axios.post('/signup',user)
                .then(response => {
                    if (response.data === 200) {
                        this.triggerModal('success', 'Success!', 'Your account has been created successfully.');
                    }

                    if (response.data === 422) {
                        this.triggerModal('error', 'Registration Failed', 'email already exist.');
                    }
                })
                .catch(error => {
                    console.log(error)
                })
        },

        triggerModal(type, title, message) {
            this.modalType = type;
            this.modalTitle = title;
            this.modalMessage = message;
            this.showModal = true;
        }
    }
}
</script>
