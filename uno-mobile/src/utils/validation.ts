export function isValidEmail(value: string): boolean {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value.trim());
}

export function normalizePhone(value: string): string {
  return value.replace(/[\s()-]/g, '').trim();
}

export function isValidPhone(value: string): boolean {
  const cleaned = normalizePhone(value);
  return /^\+?[0-9]{9,16}$/.test(cleaned);
}

export interface ValidationResult<T extends Record<string, string>> {
  valid: boolean;
  errors: Partial<T>;
}

export function validateLoginForm(values: {
  email: string;
  password: string;
}): ValidationResult<{ email: string; password: string }> {
  const errors: Partial<{ email: string; password: string }> = {};

  if (!values.email.trim()) {
    errors.email = 'Email address is required.';
  } else if (!isValidEmail(values.email)) {
    errors.email = 'Enter a valid email address.';
  }

  if (!values.password) {
    errors.password = 'Password is required.';
  } else if (values.password.length < 8) {
    errors.password = 'Password must be at least 8 characters.';
  }

  return {
    valid: Object.keys(errors).length === 0,
    errors,
  };
}

export function validateRegisterForm(values: {
  name: string;
  email: string;
  phone: string;
  password: string;
  passwordConfirmation: string;
  termsAccepted: boolean;
}): ValidationResult<{
  name: string;
  email: string;
  phone: string;
  password: string;
  passwordConfirmation: string;
  termsAccepted: string;
}> {
  const errors: Partial<{
    name: string;
    email: string;
    phone: string;
    password: string;
    passwordConfirmation: string;
    termsAccepted: string;
  }> = {};

  if (!values.name.trim()) {
    errors.name = 'Full name is required.';
  } else if (values.name.trim().length < 2) {
    errors.name = 'Enter your full name.';
  }

  if (!values.email.trim()) {
    errors.email = 'Email address is required.';
  } else if (!isValidEmail(values.email)) {
    errors.email = 'Enter a valid email address.';
  }

  if (!values.phone.trim()) {
    errors.phone = 'Phone number is required.';
  } else if (!isValidPhone(values.phone)) {
    errors.phone = 'Enter a valid phone number (9 to 16 digits).';
  }

  if (!values.password) {
    errors.password = 'Password is required.';
  } else if (values.password.length < 8) {
    errors.password = 'Password must be at least 8 characters.';
  }

  if (!values.passwordConfirmation) {
    errors.passwordConfirmation = 'Please confirm your password.';
  } else if (values.password !== values.passwordConfirmation) {
    errors.passwordConfirmation = 'Passwords do not match.';
  }

  if (!values.termsAccepted) {
    errors.termsAccepted = 'Accept the rental terms to create an account.';
  }

  return {
    valid: Object.keys(errors).length === 0,
    errors,
  };
}
