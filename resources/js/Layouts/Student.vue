<template>
    <nav class="navbar navbar-dark" style="background-color: maroon;">
        <div class="container-fluid px-3 px-md-4">
            <!-- Brand/Logo -->
            <Link class="navbar-brand d-flex align-items-center py-2" href="/student/dashboard">
                <img class="me-2" src="/assets/images/Logo-akti.png" style="height: 50px; max-height: 70px;" alt="CBT AKTI Logo">
            </Link>
            
            <!-- Centered Title -->
            <div class="mx-auto text-center">
                <span class="text-white fw-bold fs-4">CBT AKTI</span>
            </div>
            
            <!-- Logout Button -->
            <div class="d-flex" v-if="$page.props.auth.student">
                <Link href="/logout" method="POST" as="button" class="btn btn-light text-maroon fw-bold">
                    <i class="fas fa-sign-out-alt d-none d-sm-inline me-2"></i>
                    <span>LOGOUT</span>
                </Link>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container-fluid px-3 px-md-4 py-3">
        <slot />
    </main>
</template>

<script>
    //import Link
    import { Link } from '@inertiajs/vue3';

    export default {
        //register components
        components: {
            Link
        },
    }
</script>

<style scoped>
    .navbar {
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }
    
    .navbar-brand {
        transition: opacity 0.2s ease;
    }
    
    .navbar-brand:hover {
        opacity: 0.9;
    }
    
    /* Warna maroon untuk teks */
    .text-maroon {
        color: maroon;
    }
    
    /* Tombol logout yang lebih terlihat */
    .btn-light {
        background-color: white;
        border: 2px solid white;
        transition: all 0.2s ease;
    }
    
    .btn-light:hover {
        background-color: #f8f9fa;
        border-color: #f8f9fa;
        color: maroon;
    }
    
    /* Center title styling */
    .text-center {
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
    }
    
    @media (max-width: 767.98px) {
        .navbar-brand img {
            height: 40px;
        }
        
        .text-center {
            position: static;
            transform: none;
            order: -1;
            width: 100%;
            margin: 0.5rem 0;
        }
        
        .container-fluid {
            flex-wrap: wrap;
        }
        
        .navbar-brand, .d-flex {
            width: auto;
        }
    }
</style>