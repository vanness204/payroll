from flask import Flask, request, jsonify
from flask_cors import CORS

import base64
import cv2
import numpy as np
import face_recognition


# =========================================================
# FLASK APPLICATION
# =========================================================

app = Flask(__name__)

CORS(app)


# =========================================================
# CONFIGURATION
# =========================================================

MAX_IMAGE_BYTES = 6 * 1024 * 1024


# =========================================================
# IMAGE DECODER
# =========================================================

def decode_base64_image(image_data):
    """
    Decode Base64 Data URL menjadi gambar OpenCV.

    Hasil:
        BGR
        uint8
        3 channel
        C-contiguous
    """

    if not image_data:

        raise ValueError(
            "Data gambar kosong."
        )

    # -----------------------------------------------------
    # Hapus Data URL prefix
    # -----------------------------------------------------

    if "," in image_data:

        image_data = image_data.split(
            ",",
            1
        )[1]

    # -----------------------------------------------------
    # Decode Base64
    # -----------------------------------------------------

    try:

        image_bytes = base64.b64decode(
            image_data,
            validate=True
        )

    except Exception:

        raise ValueError(
            "Format Base64 gambar tidak valid."
        )

    # -----------------------------------------------------
    # Validasi ukuran
    # -----------------------------------------------------

    if not image_bytes:

        raise ValueError(
            "Data gambar kosong."
        )

    if len(image_bytes) > MAX_IMAGE_BYTES:

        raise ValueError(
            "Ukuran gambar terlalu besar. "
            "Maksimal 6 MB."
        )

    # -----------------------------------------------------
    # Bytes -> NumPy
    # -----------------------------------------------------

    np_array = np.frombuffer(
        image_bytes,
        dtype=np.uint8
    )

    # -----------------------------------------------------
    # NumPy -> OpenCV
    # -----------------------------------------------------

    image = cv2.imdecode(
        np_array,
        cv2.IMREAD_COLOR
    )

    if image is None:

        raise ValueError(
            "Gambar tidak dapat dibaca oleh OpenCV."
        )

    # -----------------------------------------------------
    # Paksa menjadi uint8
    # -----------------------------------------------------

    image = np.asarray(
        image,
        dtype=np.uint8
    )

    # -----------------------------------------------------
    # Paksa C-contiguous + memory copy baru
    # -----------------------------------------------------

    image = np.array(
        image,
        dtype=np.uint8,
        order="C",
        copy=True
    )

    # -----------------------------------------------------
    # Validasi
    # -----------------------------------------------------

    if image.ndim != 3:

        raise ValueError(
            "Gambar harus memiliki 3 dimensi."
        )

    if image.shape[2] != 3:

        raise ValueError(
            "Gambar harus memiliki 3 channel."
        )

    return image


# =========================================================
# NORMALIZE IMAGE FOR DLIB
# =========================================================

def prepare_image_for_face_recognition(image):
    """
    Mempersiapkan image agar benar-benar kompatibel
    dengan dlib / face_recognition.

    Proses:
        OpenCV BGR
        ->
        JPEG encode
        ->
        JPEG decode
        ->
        RGB uint8
        ->
        memory copy baru
    """

    if image is None:

        raise ValueError(
            "Gambar kosong."
        )

    # -----------------------------------------------------
    # Pastikan BGR uint8
    # -----------------------------------------------------

    image = np.array(
        image,
        dtype=np.uint8,
        order="C",
        copy=True
    )

    # -----------------------------------------------------
    # Pastikan 3 channel
    # -----------------------------------------------------

    if image.ndim == 2:

        image = cv2.cvtColor(
            image,
            cv2.COLOR_GRAY2BGR
        )

    elif image.ndim == 3:

        if image.shape[2] == 4:

            image = cv2.cvtColor(
                image,
                cv2.COLOR_BGRA2BGR
            )

        elif image.shape[2] != 3:

            raise ValueError(
                "Jumlah channel gambar tidak didukung."
            )

    else:

        raise ValueError(
            "Format dimensi gambar tidak didukung."
        )

    # -----------------------------------------------------
    # Encode ulang sebagai JPEG
    # -----------------------------------------------------

    success, encoded = cv2.imencode(
        ".jpg",
        image,
        [
            cv2.IMWRITE_JPEG_QUALITY,
            95
        ]
    )

    if not success:

        raise ValueError(
            "Gambar gagal dikonversi ke JPEG."
        )

    # -----------------------------------------------------
    # Decode ulang JPEG
    # -----------------------------------------------------

    decoded = cv2.imdecode(
        encoded,
        cv2.IMREAD_COLOR
    )

    if decoded is None:

        raise ValueError(
            "JPEG hasil konversi tidak dapat dibaca."
        )

    # -----------------------------------------------------
    # BGR -> RGB
    # -----------------------------------------------------

    rgb_image = cv2.cvtColor(
        decoded,
        cv2.COLOR_BGR2RGB
    )

    # -----------------------------------------------------
    # FORCE MEMORY COPY
    # -----------------------------------------------------

    rgb_image = np.array(
        rgb_image,
        dtype=np.uint8,
        order="C",
        copy=True
    )

    # -----------------------------------------------------
    # Validasi final
    # -----------------------------------------------------

    if rgb_image.dtype != np.uint8:

        raise ValueError(
            "Format RGB bukan uint8."
        )

    if rgb_image.ndim != 3:

        raise ValueError(
            "RGB image harus memiliki 3 dimensi."
        )

    if rgb_image.shape[2] != 3:

        raise ValueError(
            "RGB image harus memiliki 3 channel."
        )

    if not rgb_image.flags["C_CONTIGUOUS"]:

        raise ValueError(
            "RGB image bukan C-contiguous."
        )

    return rgb_image


# =========================================================
# FACE ENCODING
# =========================================================

def extract_face_encoding(image):
    """
    Deteksi satu wajah dan menghasilkan
    face encoding 128 dimensi.
    """

    # -----------------------------------------------------
    # Prepare image
    # -----------------------------------------------------

    rgb_image = prepare_image_for_face_recognition(
        image
    )

    # -----------------------------------------------------
    # DEBUG
    # -----------------------------------------------------

    print()
    print("=" * 60)
    print("FACE IMAGE DEBUG")
    print("=" * 60)

    print(
        "dtype       :",
        rgb_image.dtype
    )

    print(
        "shape       :",
        rgb_image.shape
    )

    print(
        "ndim        :",
        rgb_image.ndim
    )

    print(
        "contiguous  :",
        rgb_image.flags["C_CONTIGUOUS"]
    )

    print(
        "writeable   :",
        rgb_image.flags["WRITEABLE"]
    )

    print(
        "min         :",
        int(rgb_image.min())
    )

    print(
        "max         :",
        int(rgb_image.max())
    )

    print("=" * 60)

    # -----------------------------------------------------
    # FACE DETECTION
    # -----------------------------------------------------

    try:

        face_locations = (
            face_recognition.face_locations(
                rgb_image,
                number_of_times_to_upsample=1,
                model="hog"
            )
        )

    except Exception as e:

        print()
        print("=" * 60)
        print("FACE DETECTION ERROR")
        print("=" * 60)

        print(
            "TYPE :",
            type(e).__name__
        )

        print(
            "ERROR:",
            str(e)
        )

        print("=" * 60)

        raise ValueError(
            "Format gambar tidak kompatibel "
            "dengan face recognition: "
            + str(e)
        )

    # -----------------------------------------------------
    # No face
    # -----------------------------------------------------

    if len(face_locations) == 0:

        raise ValueError(
            "Wajah tidak terdeteksi. "
            "Pastikan wajah menghadap kamera, "
            "pencahayaan cukup, dan wajah terlihat jelas."
        )

    # -----------------------------------------------------
    # Multiple faces
    # -----------------------------------------------------

    if len(face_locations) > 1:

        raise ValueError(
            "Terdeteksi lebih dari satu wajah. "
            "Pastikan hanya satu orang berada "
            "di depan kamera."
        )

    # -----------------------------------------------------
    # FACE ENCODING
    # -----------------------------------------------------

    try:

        encodings = (
            face_recognition.face_encodings(
                rgb_image,
                known_face_locations=face_locations,
                num_jitters=1,
                model="small"
            )
        )

    except Exception as e:

        print()
        print("=" * 60)
        print("FACE ENCODING ERROR")
        print("=" * 60)

        print(
            "TYPE :",
            type(e).__name__
        )

        print(
            "ERROR:",
            str(e)
        )

        print("=" * 60)

        raise ValueError(
            "Face encoding gagal diproses: "
            + str(e)
        )

    # -----------------------------------------------------
    # Encoding kosong
    # -----------------------------------------------------

    if not encodings:

        raise ValueError(
            "Face encoding gagal dibuat."
        )

    encoding = encodings[0]

    # -----------------------------------------------------
    # Pastikan 128 dimensi
    # -----------------------------------------------------

    if len(encoding) != 128:

        raise ValueError(
            "Face encoding tidak valid. "
            "Encoding harus berjumlah 128 nilai."
        )

    print()
    print("=" * 60)
    print("FACE REGISTRATION BERHASIL")
    print("=" * 60)

    print(
        "Encoding length:",
        len(encoding)
    )

    print("=" * 60)
    print()

    return face_locations[0], encoding


# =========================================================
# HOME
# =========================================================

@app.route(
    "/",
    methods=["GET"]
)
def home():

    return jsonify({

        "status": True,

        "message":
            "Face Recognition API Ready",

        "service":
            "absensi-payroll",

        "version":
            "1.0"

    })


# =========================================================
# REGISTER FACE BASE64
# =========================================================

@app.route(
    "/register_base64",
    methods=["POST"]
)
def register_base64():

    try:

        # -------------------------------------------------
        # Request JSON
        # -------------------------------------------------

        data = request.get_json(
            silent=True
        )

        if not data:

            return jsonify({

                "status": False,

                "message":
                    "Request JSON tidak ditemukan."

            }), 400

        # -------------------------------------------------
        # Data
        # -------------------------------------------------

        image_data = data.get(
            "image"
        )

        employee_id = data.get(
            "employee_id"
        )

        # -------------------------------------------------
        # Validate image
        # -------------------------------------------------

        if not image_data:

            return jsonify({

                "status": False,

                "message":
                    "Data image wajib dikirim."

            }), 422

        # -------------------------------------------------
        # Validate employee
        # -------------------------------------------------

        if not employee_id:

            return jsonify({

                "status": False,

                "message":
                    "employee_id wajib dikirim."

            }), 422

        # -------------------------------------------------
        # Decode image
        # -------------------------------------------------

        image = decode_base64_image(
            image_data
        )

        # -------------------------------------------------
        # Extract face
        # -------------------------------------------------

        face_location, encoding = (
            extract_face_encoding(
                image
            )
        )

        # -------------------------------------------------
        # Encoding -> list
        # -------------------------------------------------

        encoding_list = (
            encoding.tolist()
        )

        # -------------------------------------------------
        # Face location
        # -------------------------------------------------

        top, right, bottom, left = (
            face_location
        )

        # -------------------------------------------------
        # Response
        # -------------------------------------------------

        return jsonify({

            "status":
                True,

            "message":
                "Registrasi wajah berhasil.",

            "employee_id":
                employee_id,

            "face_encoding":
                encoding_list,

            "face_location": {

                "top":
                    int(top),

                "right":
                    int(right),

                "bottom":
                    int(bottom),

                "left":
                    int(left)

            },

            "encoding_length":
                len(encoding_list)

        })

    # -----------------------------------------------------
    # Validation error
    # -----------------------------------------------------

    except ValueError as e:

        return jsonify({

            "status":
                False,

            "message":
                str(e)

        }), 422

    # -----------------------------------------------------
    # Unexpected error
    # -----------------------------------------------------

    except Exception as e:

        app.logger.exception(
            "Register face error"
        )

        return jsonify({

            "status":
                False,

            "message":
                "Terjadi kesalahan pada "
                "face recognition.",

            "error":
                str(e)

        }), 500


# =========================================================
# RECOGNIZE FACE
# =========================================================

@app.route(
    "/recognize",
    methods=["POST"]
)
def recognize():

    try:

        # -------------------------------------------------
        # File check
        # -------------------------------------------------

        if "image" not in request.files:

            return jsonify({

                "status":
                    False,

                "message":
                    "File image wajib dikirim."

            }), 422

        # -------------------------------------------------
        # Get file
        # -------------------------------------------------

        file = request.files["image"]

        if file.filename == "":

            return jsonify({

                "status":
                    False,

                "message":
                    "File gambar kosong."

            }), 422

        # -------------------------------------------------
        # Read bytes
        # -------------------------------------------------

        image_bytes = file.read()

        if not image_bytes:

            return jsonify({

                "status":
                    False,

                "message":
                    "Data gambar kosong."

            }), 422

        # -------------------------------------------------
        # Size validation
        # -------------------------------------------------

        if len(image_bytes) > MAX_IMAGE_BYTES:

            return jsonify({

                "status":
                    False,

                "message":
                    "Ukuran gambar terlalu besar. "
                    "Maksimal 6 MB."

            }), 422

        # -------------------------------------------------
        # Bytes -> NumPy
        # -------------------------------------------------

        np_array = np.frombuffer(
            image_bytes,
            dtype=np.uint8
        )

        # -------------------------------------------------
        # Decode
        # -------------------------------------------------

        image = cv2.imdecode(
            np_array,
            cv2.IMREAD_COLOR
        )

        if image is None:

            return jsonify({

                "status":
                    False,

                "message":
                    "Gambar tidak dapat dibaca."

            }), 422

        # -------------------------------------------------
        # Extract face
        # -------------------------------------------------

        face_location, encoding = (
            extract_face_encoding(
                image
            )
        )

        # -------------------------------------------------
        # Response
        # -------------------------------------------------

        return jsonify({

            "status":
                True,

            "message":
                "Wajah berhasil dideteksi.",

            "face_encoding":
                encoding.tolist(),

            "face_location": {

                "top":
                    int(face_location[0]),

                "right":
                    int(face_location[1]),

                "bottom":
                    int(face_location[2]),

                "left":
                    int(face_location[3])

            },

            "encoding_length":
                len(encoding)

        })

    # -----------------------------------------------------
    # Validation error
    # -----------------------------------------------------

    except ValueError as e:

        return jsonify({

            "status":
                False,

            "message":
                str(e)

        }), 422

    # -----------------------------------------------------
    # Unexpected error
    # -----------------------------------------------------

    except Exception as e:

        app.logger.exception(
            "Recognize error"
        )

        return jsonify({

            "status":
                False,

            "message":
                "Terjadi kesalahan pada "
                "face recognition.",

            "error":
                str(e)

        }), 500


# =========================================================
# RUN FLASK
# =========================================================

if __name__ == "__main__":

    print()
    print("=" * 60)
    print("FACE RECOGNITION API")
    print("=" * 60)
    print(
        "URL       : http://127.0.0.1:5000"
    )
    print(
        "REGISTER  : POST /register_base64"
    )
    print(
        "RECOGNIZE : POST /recognize"
    )
    print("=" * 60)
    print()

    app.run(
        host="127.0.0.1",
        port=5000,
        debug=True
    )
