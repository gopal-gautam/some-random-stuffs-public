Setting up intune

1. Obtain an Intune trial / free developer tenant – Sign up for the Microsoft Intune free trial, which creates a dedicated Microsoft Entra ID tenant ( https://intune.microsoft.com ) and gives you an Intune Plan 1 subscription [0]. The free trial includes Microsoft Entra ID P1/P2 and Intune Plan 1 licenses [0].

2. Configure MDM authority – After sign‑up the MDM authority is automatically set to Intune; you can verify this in the tenant‑administration page [0].

3. Enable automatic enrollment – In the Intune admin center go to Windows Enrollment > Automatic Enrollment and set the MDM user scope to Some or All (devices are joined to Entra ID and managed by Intune) [1].

4. Create device categories and dynamic groups –
* Create a device category in the admin center (e.g., “HR”) [2].
* Use the category name to build a dynamic Microsoft Entra security group that automatically adds devices with that category [2].
* Device categories are the basis for device‑group mapping, which automatically adds devices to the corresponding group [2].

5. Prepare a Windows lab device – Use a Windows 10/11 VM (or physical mini‑PC) with at least 2 vCPU and 4 GB RAM; TPM 2.0 is required for Autopilot [3]. Hyper‑V snapshots let you reset the device quickly [3].

6. Enroll the device –
* Azure AD‑join the device during OOBE (or connect later via Settings > Accounts > Access work or school).
* The device will be automatically enrolled when it checks in with Intune [1].
* Verify the device appears under Devices > Windows > Windows Enrollment and is listed as “Imported” [4].

7. Optional: Windows Autopilot zero‑touch enrollment –
* Collect the hardware hash (e.g., using Get‑WindowsAutopilotInfo) and upload it via a CSV file [5].
* In the Intune admin center create a Windows Autopilot deployment profile, choosing User‑driven or Self‑deploying mode [6].
* Assign the profile to the appropriate device group [6] and monitor the profile‑status column until the device shows “Assigned” [6].

8. Create compliance policies – In the admin center go to Compliance > Create policy, select the platform (e.g., Windows 10+), name the policy, configure compliance rules, and assign it to one or more device groups [7].

9. Deploy applications – Upload LOB apps (MSI, APPX, MSIX) to Intune and assign them to devices or users. Apps can be installed in user context (user‑based) or device context (device‑based) [8]. Device‑context apps must be assigned to a device group [8].

10. Test and monitor – Check the device’s compliance status and app assignments in the Intune portal. Devices receive policy updates according to the refresh cycle (typically a few minutes after enrollment) [7].

11. Home‑lab tips – Use inexpensive mini‑PCs or VMs, keep snapshots for quick resets, ensure TPM 2.0 for Autopilot, and consider using the Microsoft 365 Developer Program for a fully‑featured sandbox