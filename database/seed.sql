INSERT INTO parents (phone, address)
VALUES ('0780000000', 'Kigali, Rwanda');

INSERT INTO children (
    parent_id,
    full_name,
    date_of_birth,
    gender,
    enrollment_date
)
VALUES (
    1,
    'Alex Example',
    '2022-05-10',
    'Male',
    '2026-01-15'
);

INSERT INTO attendance (
    child_id,
    attendance_date,
    status
)
VALUES (
    1,
    '2026-11-16',
    'Present'
);

INSERT INTO payments (
    child_id,
    amount,
    payment_date,
    payment_method,
    status
)
VALUES (
    1,
    50000.00,
    '2026-11-16',
    'Mobile Money',
    'Paid'
);