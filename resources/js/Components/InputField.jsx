import React from 'react';

export default function InputField({
	name,
	label,
	type = 'text',
	value,
	onChange,
	required = false,
	disabled = false
}) {
	return (
		<div className="mb-4">
			<label htmlFor={name} className="block text-sm font-medium leading-6 mb-1">{label}</label>
			<input
				type={type}
				name={name}
				id={name}
				value={value}
				onChange={onChange}
				required={required}
				disabled={disabled}
				className="block w-full rounded-md border-0 py-1.5 px-2 ring-1 ring-inset ring-gray-500 placeholder:text-gray-400 sm:text-sm sm:leading-6"
			/>
		</div>
	);
};