<template>
    <Head>
        <title>Konfirmasi Ujian - Aplikasi Ujian Online</title>
    </Head>
    <div class="row">
        <div class="col-md-12">
            <Link
                href="/student/dashboard"
                class="btn btn-md btn-primary border-0 shadow mb-3"
                type="button"
                ><i class="fa fa-long-arrow-alt-left me-2"></i> Kembali</Link
            >
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <h5><i class="fa fa-file"></i> Deskripsi Ujian</h5>
                    <hr />
                    <div v-html="exam_group.exam.description"></div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <h5><i class="fa fa-list-ul"></i> Detail Peserta</h5>
                    <hr />
                    <div class="table-responsive">
                        <table
                            class="table table-centered table-nowrap mb-0 rounded"
                        >
                            <thead>
                                <tr>
                                    <td class="fw-bold">Email</td>
                                    <td>{{ exam_group.student.email }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Nama Lengkap</td>
                                    <td>{{ exam_group.student.name }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Kelas</td>
                                    <td>
                                        {{ exam_group.student.classroom.title }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Ujian</td>
                                    <td>{{ exam_group.exam.title }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Mata Pelajaran</td>
                                    <td>{{ exam_group.exam.lesson.title }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Durasi</td>
                                    <td>
                                        {{ exam_group.exam.duration }} Menit
                                    </td>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div v-if="grade.end_time == null">
                        <button
                            @click="startFaceVerification"
                            class="btn btn-md btn-success border-0 shadow w-100 mt-2 text-white"
                            :disabled="isVerifying"
                        >
                            <i class="fas fa-camera me-2"></i>
                            {{
                                isVerifying ? "Memverifikasi..." : "Mulai Ujian"
                            }}
                        </button>
                    </div>
                    <div v-else>
                        <button
                            class="btn btn-md btn-primary border-0 shadow w-100 mt-2"
                            disabled
                        >
                            Sudah Mengerjakan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Face Verification Modal -->
    <div
        class="modal fade"
        id="faceVerificationModal"
        tabindex="-1"
        ref="faceVerificationModal"
    >
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-camera me-2"></i>
                        Verifikasi Wajah
                    </h5>
                </div>
                <div class="modal-body text-center">
                    <div v-if="!capturedImage" class="mb-3">
                        <p class="text-muted">Meminta izin kamera...</p>
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                    <div v-else>
                        <img
                            :src="capturedImage"
                            class="img-fluid rounded mb-3"
                            style="max-width: 300px"
                            alt="Captured Face"
                        />
                        <p class="text-muted">
                            Foto wajah berhasil diambil. Sedang memverifikasi...
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
//import layout student
import LayoutStudent from "../../../Layouts/Student.vue";

//import Head and Link from Inertia
import { Head, Link } from "@inertiajs/vue3";

export default {
    //layout
    layout: LayoutStudent,

    //register components
    components: {
        Head,
        Link,
    },

    //props
    props: {
        exam_group: Object,
        grade: Object,
    },

    data() {
        return {
            capturedImage: null,
            isVerifying: false,
            stream: null,
            videoTrack: null,
        };
    },

    methods: {
        async startFaceVerification() {
            this.isVerifying = true;

            try {
                // Request camera access
                this.stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        width: { ideal: 640 },
                        height: { ideal: 480 },
                    },
                });

                // Get video track
                this.videoTrack = this.stream.getVideoTracks()[0];

                // Create ImageCapture
                const imageCapture = new ImageCapture(this.videoTrack);

                // Take photo
                const photo = await imageCapture.takePhoto({
                    imageWidth: 640,
                    imageHeight: 480,
                });

                // Convert to base64
                const reader = new FileReader();
                reader.onloadend = () => {
                    this.capturedImage = reader.result;
                    this.verifyFace(reader.result);
                };
                reader.readAsDataURL(photo);
            } catch (error) {
                console.error("Camera error:", error);
                alert(
                    "Gagal mengakses kamera. Pastikan Anda mengizinkan akses kamera dan kamera berfungsi dengan baik."
                );
                this.isVerifying = false;
            }
        },

        async verifyFace(capturePath) {
            try {
                // Show face verification modal
                const faceVerificationModal = new bootstrap.Modal(
                    this.$refs.faceVerificationModal
                );
                faceVerificationModal.show();

                // Send to Laravel for verification
                const response = await fetch("/student/exam/face-verify", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document
                            .querySelector('meta[name="csrf-token"]')
                            .getAttribute("content"),
                    },
                    body: JSON.stringify({
                        capture_path: capturePath,
                    }),
                });

                const result = await response.json();

                if (result.success) {
                    // Face verification successful
                    faceVerificationModal.hide();

                    if (result.warning) {
                        alert(
                            "✅ " + result.message + "\n\n⚠️ " + result.warning
                        );
                    } else {
                        alert("✅ " + result.message);
                    }

                    // Redirect to exam start
                    window.location.href = `/student/exam-start/${this.exam_group.id}`;
                } else {
                    // Face verification failed
                    faceVerificationModal.hide();

                    let errorMessage = "❌ " + result.message;

                    if (result.details) {
                        errorMessage += "\n\n🔍 Detail Error:";
                        errorMessage +=
                            "\n- Tipe Error: " + result.details.error_type;

                        if (result.details.solution) {
                            errorMessage +=
                                "\n- Solusi: " + result.details.solution;
                        }

                        if (result.details.student_email) {
                            errorMessage +=
                                "\n- Email: " + result.details.student_email;
                        }

                        if (result.details.pmb_url) {
                            errorMessage +=
                                "\n- PMB URL: " + result.details.pmb_url;
                        }

                        if (result.details.timestamp) {
                            errorMessage +=
                                "\n- Waktu: " + result.details.timestamp;
                        }
                    }

                    alert(errorMessage);
                    this.isVerifying = false;
                }
            } catch (error) {
                console.error("Verification error:", error);
                const faceVerificationModal = bootstrap.Modal.getInstance(
                    this.$refs.faceVerificationModal
                );
                faceVerificationModal.hide();
                alert(
                    "Terjadi kesalahan saat verifikasi wajah. Silakan coba lagi."
                );
                this.isVerifying = false;
            } finally {
                // Stop camera
                if (this.stream) {
                    this.stream.getTracks().forEach((track) => track.stop());
                }
            }
        },
    },

    beforeUnmount() {
        // Clean up camera when component is destroyed
        if (this.stream) {
            this.stream.getTracks().forEach((track) => track.stop());
        }
    },
};
</script>

<style></style>
