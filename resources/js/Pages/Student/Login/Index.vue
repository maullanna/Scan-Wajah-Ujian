<template>
    <Head>
        <title>Login Peserta - CBT AKTI</title>
    </Head>
    <div class="row justify-content-center mt-5">
        <div class="col-md-5">
            <div
                class="bg-white shadow border-0 rounded border-light p-4 p-lg-5 w-100 fmxw-500"
            >
                <h4 class="text-center mb-2">Login</h4>
                <p class="text-center text-muted mb-4">
                    Silakan login menggunakan email dan password PMB.
                </p>

                <div v-if="errors.message" class="alert alert-danger mt-2">
                    {{ errors.message }}
                </div>
                <div
                    v-if="$page.props.session.error"
                    class="alert alert-danger mt-2"
                >
                    {{ $page.props.session.error }}
                </div>
                <form @submit.prevent="submit" class="mt-4">
                    <div class="form-group mb-4">
                        <label for="email">Email</label>
                        <div class="input-group">
                            <span class="input-group-text" id="basic-addon1">
                                <i class="fa fa-key"></i>
                            </span>
                            <input
                                type="email"
                                class="form-control"
                                v-model="form.email"
                                placeholder="email"
                            />
                        </div>
                        <div
                            v-if="errors.email"
                            class="alert alert-danger mt-2"
                        >
                            {{ errors.email }}
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="form-group mb-4">
                            <label for="password">Password</label>
                            <div class="input-group">
                                <span
                                    class="input-group-text"
                                    id="basic-addon2"
                                >
                                    <i class="fa fa-lock"></i>
                                </span>
                                <input
                                    type="password"
                                    placeholder="Password"
                                    class="form-control"
                                    v-model="form.password"
                                />
                            </div>
                            <div
                                v-if="errors.password"
                                class="alert alert-danger mt-2"
                            >
                                {{ errors.password }}
                            </div>
                        </div>

                        <div
                            class="d-flex justify-content-between align-items-top mb-4"
                        >
                            <div class="form-check">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    value=""
                                    id="remember"
                                />
                                <label
                                    class="form-check-label mb-0"
                                    for="remember"
                                >
                                    Remember me
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-gray-800">
                            LOGIN
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script>
//import layout
import LayoutStudent from "../../../Layouts/Student.vue";

//import Head from Inertia
import { Head, router } from "@inertiajs/vue3";

//import reactive
import { reactive } from "vue";

export default {
    //layout
    layout: LayoutStudent,

    //register component
    components: {
        Head,
    },

    //props
    props: {
        errors: Object,
    },

    //inisialisasi composition API
    setup() {
        //define form state
        const form = reactive({
            email: "",
            password: "",
        });

        //submit method
        const submit = () => {
            //send data to server
            router.post("/students/login", {
                email: form.email,
                password: form.password,
            });
        };

        //return
        return {
            form,
            submit,
        };
    },
};
</script>

<style></style>
