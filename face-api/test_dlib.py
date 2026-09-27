import cv2
import dlib
import numpy as np


print("=" * 60)
print("TEST DLIB LANGSUNG")
print("=" * 60)

print("Python :", __import__("sys").version)
print("NumPy  :", np.__version__)
print("dlib   :", dlib.__version__)

# =========================================================
# BACA FOTO
# =========================================================

img = cv2.imread(
    "test.jpg",
    cv2.IMREAD_COLOR
)

if img is None:
    print()
    print("ERROR: test.jpg tidak ditemukan.")
    print()
    print("Taruh foto wajah dengan nama:")
    print("test.jpg")
    print()
    print("di folder:")
    print(r"D:\laragon\www\absensi-payroll\face-api")
    exit()

print()
print("OpenCV")
print("-" * 60)
print("dtype :", img.dtype)
print("shape :", img.shape)
print("ndim  :", img.ndim)

# =========================================================
# BGR -> RGB
# =========================================================

rgb = cv2.cvtColor(
    img,
    cv2.COLOR_BGR2RGB
)

# =========================================================
# FORCE NUMPY
# =========================================================

rgb = np.array(
    rgb,
    dtype=np.uint8,
    order="C",
    copy=True
)

print()
print("RGB")
print("-" * 60)
print("dtype      :", rgb.dtype)
print("shape      :", rgb.shape)
print("ndim       :", rgb.ndim)
print(
    "contiguous :",
    rgb.flags["C_CONTIGUOUS"]
)
print(
    "writeable  :",
    rgb.flags["WRITEABLE"]
)
print(
    "min        :",
    int(rgb.min())
)
print(
    "max        :",
    int(rgb.max())
)

# =========================================================
# DLIB
# =========================================================

print()
print("=" * 60)
print("MENJALANKAN DLIB")
print("=" * 60)

detector = dlib.get_frontal_face_detector()

try:

    faces = detector(
        rgb,
        1
    )

    print()
    print(">>> DLIB BERHASIL <<<")
    print(
        "Jumlah wajah:",
        len(faces)
    )

    for i, face in enumerate(faces):

        print(
            f"Wajah {i + 1}:",
            "left =", face.left(),
            "top =", face.top(),
            "right =", face.right(),
            "bottom =", face.bottom()
        )

except Exception as e:

    print()
    print(">>> DLIB ERROR <<<")
    print(
        "Type:",
        type(e).__name__
    )
    print(
        "Error:",
        str(e)
    )

print()
print("=" * 60)
