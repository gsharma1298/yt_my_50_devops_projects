variable "vpc_cidr" {
  type = string
}

variable "public_subnets" {
  type = list(string)
}

variable "availability_zones" {
  type = list(string)

  validation {
    condition     = length(var.availability_zones) > 0
    error_message = "At least one availability zone is required."
  }
}

variable "environment" {
  type = string
}

variable "allowed_ssh_cidr" {
  type    = list(string)
  default = []
}

variable "tags" {
  type    = map(string)
  default = {}
}
