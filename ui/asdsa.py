# Gravitational constant
G = 6.674e-11  # N·m²/kg²

# Given values
d = 6  # meters
m1 = 300  # kg
m2_values = [100, 200, 300, 400, 500]  # kg

# Calculate gravitational forces
forces = [G * (m1 * m2) / d**2 for m2 in m2_values]
forces
