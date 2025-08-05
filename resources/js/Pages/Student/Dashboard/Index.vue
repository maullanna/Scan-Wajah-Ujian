<template>
    <Head>
        <title>Dashboard Siswa - Aplikasi Ujian Online</title>
    </Head>

    <div class="container-fluid px-3 px-md-4 py-3">
        <!-- Welcome Alert -->
        <div class="row">
            <div class="col-12">
                <div class="alert alert-success border-0 shadow-sm mb-4">
                    <h5 class="mb-0">
                        Selamat Datang <strong>{{ auth.student.name }}</strong>
                    </h5>
                </div>
            </div>
        </div>

        <!-- Exam Cards -->
        <div class="row" v-if="exam_groups.length > 0">
            <div
                class="col-12 col-lg-6 mb-4"
                v-for="(data, index) in exam_groups"
                :key="index"
            >
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">
                            {{ data.exam_group.exam.title }}
                        </h5>
                        <hr class="mt-2 mb-3" />

                        <div class="table-responsive">
                            <table class="table table-sm table-borderless mb-0">
                                <tbody>
                                    <tr>
                                        <td
                                            class="fw-bold"
                                            style="width: 120px"
                                        >
                                            Mata Pelajaran
                                        </td>
                                        <td>
                                            {{
                                                data.exam_group.exam.lesson
                                                    .title
                                            }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Kelas</td>
                                        <td>
                                            {{
                                                data.exam_group.student
                                                    .classroom.title
                                            }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Sesi</td>
                                        <td>
                                            {{
                                                data.exam_group.exam_session
                                                    .title
                                            }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Mulai</td>
                                        <td>
                                            {{
                                                formatDateTime(
                                                    data.exam_group.exam_session
                                                        .start_time
                                                )
                                            }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Selesai</td>
                                        <td>
                                            {{
                                                formatDateTime(
                                                    data.exam_group.exam_session
                                                        .end_time
                                                )
                                            }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-auto pt-3">
                            <!-- cek waktu selesai -->
                            <div v-if="data.grade.end_time == null">
                                <!-- cek apakah ujian sudah dimulai, tapi waktu masih ada -->
                                <div
                                    v-if="
                                        examTimeRangeChecker(
                                            data.exam_group.exam_session
                                                .start_time,
                                            data.exam_group.exam_session
                                                .end_time
                                        )
                                    "
                                >
                                    <div v-if="data.grade.start_time == null">
                                        <button
                                            @click="
                                                startFaceVerification(
                                                    data.exam_group
                                                )
                                            "
                                            class="btn btn-success w-100 text-white"
                                            :disabled="isVerifying"
                                        >
                                            <i class="fas fa-camera me-2"></i
                                            >{{
                                                isVerifying
                                                    ? "Memverifikasi..."
                                                    : "Kerjakan"
                                            }}
                                        </button>
                                    </div>
                                    <div v-else>
                                        <Link
                                            :href="`/student/exam/${data.exam_group.id}/1`"
                                            class="btn btn-info w-100"
                                        >
                                            <i
                                                class="fas fa-arrow-right me-2"
                                            ></i
                                            >Lanjut Kerjakan
                                        </Link>
                                    </div>
                                </div>

                                <div v-else>
                                    <!-- ujian belum mulai-->
                                    <div
                                        v-if="
                                            examTimeStartChecker(
                                                data.exam_group.exam_session
                                                    .start_time
                                            )
                                        "
                                    >
                                        <button
                                            class="btn btn-secondary w-100"
                                            disabled
                                        >
                                            <i class="fas fa-clock me-2"></i
                                            >Belum Mulai
                                        </button>
                                    </div>

                                    <!-- ujian terlewat -->
                                    <div
                                        v-if="
                                            examTimeEndChecker(
                                                data.exam_group.exam_session
                                                    .end_time
                                            )
                                        "
                                    >
                                        <button
                                            class="btn btn-danger w-100"
                                            disabled
                                        >
                                            <i
                                                class="fas fa-exclamation-circle me-2"
                                            ></i
                                            >Waktu Terlewat
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div v-else>
                                <button class="btn btn-danger w-100" disabled>
                                    <i class="fas fa-check-circle me-2"></i
                                    >Sudah Dikerjakan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- No Exams Available -->
        <div class="row" v-else>
            <div class="col-12">
                <div class="alert alert-danger border-0 shadow-sm">
                    <i class="fas fa-info-circle me-2"></i> Tidak ada ujian yang
                    tersedia
                </div>
            </div>
        </div>

        <!-- Warning Modal -->
        <div
            class="modal fade"
            id="warningModal"
            tabindex="-1"
            ref="warningModal"
        >
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Pemberitahuan Ujian
                        </h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                        ></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-warning">
                            <strong>Perhatian!</strong> Sebelum memulai ujian,
                            pastikan Anda telah membaca dan memahami ketentuan
                            berikut:
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <i class="fas fa-video text-primary me-2"></i>
                                Sistem akan merekam kegiatan Anda selama ujian
                                berlangsung
                            </li>
                            <li class="list-group-item">
                                <i class="fas fa-camera text-primary me-2"></i>
                                Peserta wajib menyalakan kamera dan mengizinkan
                                akses kamera
                            </li>
                            <li class="list-group-item">
                                <i
                                    class="fas fa-user-check text-primary me-2"
                                ></i>
                                Sistem akan melakukan verifikasi wajah sebelum
                                ujian dimulai
                            </li>
                            <li class="list-group-item">
                                <i class="fas fa-focus text-primary me-2"></i>
                                Kerjakan ujian dengan fokus dan jujur
                            </li>
                            <li class="list-group-item">
                                <i class="fas fa-ban text-danger me-2"></i>
                                Dilarang membuka tab atau aplikasi lain selama
                                ujian
                            </li>
                            <li class="list-group-item">
                                <i class="fas fa-ban text-danger me-2"></i>
                                Dilarang mencontek atau bekerja sama dengan
                                peserta lain
                            </li>
                            <li class="list-group-item">
                                <i class="fas fa-ban text-danger me-2"></i>
                                Ujian hanya boleh dikerjakan oleh peserta yang
                                terdaftar
                            </li>
                        </ul>
                    </div>
                    <div class="modal-footer">
                        <button
                            type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal"
                        >
                            <i class="fas fa-times me-2"></i>Batal
                        </button>
                        <button
                            type="button"
                            class="btn btn-warning"
                            @click="redirectToConfirmation"
                        >
                            <i class="fas fa-check me-2"></i>Saya Setuju
                        </button>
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
                        <!-- Camera Preview -->
                        <div v-if="!capturedImage && !cameraError" class="mb-3">
                            <p class="text-muted mb-3">
                                Meminta izin kamera...
                            </p>
                            <video
                                ref="videoElement"
                                autoplay
                                playsinline
                                muted
                                class="img-fluid rounded border"
                                style="max-width: 400px; max-height: 300px"
                            ></video>
                            <div class="mt-3">
                                <button
                                    @click="capturePhoto"
                                    class="btn btn-primary"
                                    :disabled="!stream"
                                >
                                    <i class="fas fa-camera me-2"></i>
                                    Ambil Foto
                                </button>
                            </div>
                        </div>

                        <!-- Loading Spinner -->
                        <div v-if="!capturedImage && cameraError" class="mb-3">
                            <p class="text-muted">Meminta izin kamera...</p>
                            <div
                                class="spinner-border text-primary"
                                role="status"
                            >
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>

                        <!-- Captured Image -->
                        <div v-if="capturedImage" class="mb-3">
                            <img
                                :src="capturedImage"
                                class="img-fluid rounded mb-3"
                                style="max-width: 300px"
                                alt="Captured Face"
                            />
                            <p class="text-muted">
                                Foto wajah berhasil diambil. Sedang
                                memverifikasi...
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
//import layout student
import LayoutStudent from "../../../Layouts/Student.vue";

//import Link from Inertia
import { Link, router } from "@inertiajs/vue3";

export default {
    //layout
    layout: LayoutStudent,

    //register components
    components: {
        Link,
    },

    //register props
    props: {
        exam_groups: Array,
        auth: Object,
    },

    data() {
        return {
            selectedExam: null,
            capturedImage: null,
            isVerifying: false,
            stream: null,
            videoTrack: null,
            cameraError: false,
        };
    },

    methods: {
        formatDateTime(datetime) {
            if (!datetime) return "-";
            const options = {
                day: "numeric",
                month: "long",
                year: "numeric",
                hour: "2-digit",
                minute: "2-digit",
            };
            return new Date(datetime).toLocaleDateString("id-ID", options);
        },

        showWarningModal(examGroup) {
            this.selectedExam = examGroup;
            const modal = new bootstrap.Modal(this.$refs.warningModal);
            modal.show();
        },

        redirectToConfirmation() {
            // Close warning modal
            const warningModal = bootstrap.Modal.getInstance(
                this.$refs.warningModal
            );
            warningModal.hide();

            // Redirect to exam confirmation page
            router.visit(`/student/exam-confirmation/${this.selectedExam.id}`);
        },

        async startFaceVerification(examGroup) {
            console.log("startFaceVerification called with:", examGroup);
            this.selectedExam = examGroup;
            this.isVerifying = true;
            this.cameraError = false;
            this.capturedImage = null;

            try {
                console.log("Requesting camera access...");
                // Request camera access
                this.stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        width: { ideal: 640 },
                        height: { ideal: 480 },
                    },
                });

                // Show face verification modal
                const faceVerificationModal = new bootstrap.Modal(
                    this.$refs.faceVerificationModal
                );
                faceVerificationModal.show();

                // Set video stream to video element
                if (this.$refs.videoElement) {
                    this.$refs.videoElement.srcObject = this.stream;
                }

                // Get video track
                this.videoTrack = this.stream.getVideoTracks()[0];
            } catch (error) {
                console.error("Camera error:", error);
                this.cameraError = true;
                alert(
                    "Gagal mengakses kamera. Pastikan Anda mengizinkan akses kamera dan kamera berfungsi dengan baik."
                );
                this.isVerifying = false;
            }
        },

        async capturePhoto() {
            try {
                if (!this.videoTrack) {
                    throw new Error("Video track not available");
                }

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
                console.error("Photo capture error:", error);
                alert("Gagal mengambil foto. Silakan coba lagi.");
            }
        },

        async verifyFace(capturePath) {
            try {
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

                    // Show warning modal after successful verification
                    this.showWarningModal(this.selectedExam);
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

        // Time checking methods (if they exist)
        examTimeRangeChecker(startTime, endTime) {
            const now = new Date();
            const start = new Date(startTime);
            const end = new Date(endTime);
            return now >= start && now <= end;
        },

        examTimeStartChecker(startTime) {
            const now = new Date();
            const start = new Date(startTime);
            return now < start;
        },

        examTimeEndChecker(endTime) {
            const now = new Date();
            const end = new Date(endTime);
            return now > end;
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

<style scoped>
.card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1) !important;
}

.btn {
    transition: all 0.2s ease;
}

@media (max-width: 767.98px) {
    .card-body {
        padding: 1rem;
    }

    .table-responsive {
        font-size: 0.9rem;
    }
}

@media (max-width: 575.98px) {
    .alert h5 {
        font-size: 1rem;
    }

    .card-title {
        font-size: 1.1rem;
    }
}
</style>
